const puppeteer = require('puppeteer');
const fs = require('fs');
const path = require('path');

const BASE_URL = 'http://erp.local';
const SCREENSHOTS_DIR = path.join(__dirname, 'screenshots');
const OUTPUT_PDF = path.join(__dirname, 'Ghid_Utilizator_ERP.pdf');

const MODULES = [
    {
        id: 'dashboard',
        title: '1. Dashboard',
        url: '/dashboard',
        description: 'Dashboard-ul este pagina principală a aplicației ERP. Aici aveți o vedere de ansamblu asupra întregii activități a asociației.',
        features: [
            'Statistici generale: număr sponsori activi, contribuții totale, sarcini în progres, angajați, resurse',
            'Sarcini apropiate: lista sarcinilor cu termen limită apropiat, cu prioritatea și persoana responsabilă',
            'Contribuții recente: ultimele contribuții primite, cu sponsor, tip și sumă',
            'Alerte: indicatoare vizuale pentru sarcini întârziate sau resurse cu stoc redus',
        ],
        usage: 'Dashboard-ul se încarcă automat după autentificare. Faceți click pe orice card sau link pentru a naviga direct la modulul respectiv.',
    },
    {
        id: 'sponsors',
        title: '2. Sponsori și Susținători',
        url: '/sponsors',
        description: 'Modulul de Sponsori permite gestionarea completă a sponsorilor, partenerilor și donatorilor asociației. Fiecare sponsor poate avea mai multe persoane de contact și poate fi asociat cu contracte și contribuții.',
        features: [
            'Lista sponsorilor cu filtrare după tip (Sponsor Principal, Partener, Donator etc.) și căutare după nume',
            'Creare sponsor nou cu informații complete: nume, email, telefon, adresă, tip sponsor, status',
            'Vizualizare detaliată a unui sponsor cu contractele și contribuțiile asociate',
            'Gestionare persoane de contact pentru fiecare sponsor',
            'Protecție la ștergere: un sponsor cu contracte active nu poate fi șters',
        ],
        usage: 'Din meniu, accesați "Sponsori". Apăsați "Adaugă Sponsor" pentru a crea un sponsor nou. Pentru a vedea detalii, faceți click pe numele sponsorului din listă.',
    },
    {
        id: 'sponsors-create',
        title: '2.1. Creare Sponsor',
        url: '/sponsors/create',
        description: 'Formularul de creare a unui sponsor nou.',
        features: [],
        usage: 'Completați câmpurile obligatorii (marcate cu *) și apăsați "Salvează". Sponsorul va apărea imediat în lista principală.',
    },
    {
        id: 'contracts',
        title: '3. Contracte',
        url: '/contracts',
        description: 'Modulul de Contracte permite înregistrarea și urmărirea tuturor contractelor dintre asociație și sponsori/parteneri. Include monitorizarea progresului și a termenelor.',
        features: [
            'Lista contractelor cu status (activ, expirat, anulat), progres procentual și termen',
            'Creare contract cu asociere la un sponsor existent',
            'Încărcare document contract (PDF)',
            'Bară de progres vizuală pentru fiecare contract',
            'Filtrare și căutare avansată',
        ],
        usage: 'Accesați "Contracte" din meniu. Fiecare contract afișează o bară de progres. Faceți click pe un contract pentru a vedea detalii complete, document atașat și istoric.',
    },
    {
        id: 'contributions',
        title: '4. Contribuții',
        url: '/contributions',
        description: 'Modulul de Contribuții gestionează toate donațiile, sponsorizările și contribuțiile non-financiare primite de asociație. Suportă atât contribuții financiare cât și donații în natură sau voluntariat.',
        features: [
            'Lista contribuțiilor cu sponsor, tip, sumă și dată',
            'Tipuri de contribuții: Donație (financiar), Sponsorizare (financiar), Voluntariat (non-financiar), Donație în natură',
            'Validare automată: contribuțiile financiare necesită obligatoriu o sumă',
            'Asociere cu sponsori și contracte existente',
            'Metode de plată: Transfer Bancar, Numerar, Card, PayPal',
        ],
        usage: 'Accesați "Contribuții" din meniu. La creare, selectați tipul contribuției — dacă este financiar, câmpul "Sumă" devine obligatoriu automat.',
    },
    {
        id: 'services',
        title: '5. Servicii',
        url: '/services',
        description: 'Modulul de Servicii permite definirea și gestionarea serviciilor oferite de asociație (concerte, masterclass-uri, workshop-uri etc.).',
        features: [
            'Catalog de servicii cu nume, descriere și status',
            'Creare și editare servicii',
            'Asociere cu platforme de distribuție',
        ],
        usage: 'Accesați "Servicii" din meniu. Apăsați "Adaugă Serviciu" pentru a defini un serviciu nou.',
    },
    {
        id: 'platforms',
        title: '5.1. Platforme',
        url: '/platforms',
        description: 'Sub-modulul Platforme gestionează canalele de comunicare și distribuție (Facebook, Site web, YouTube etc.).',
        features: [
            'Lista platformelor cu nume și URL',
            'Creare platforme noi',
            'Asociere cu servicii și abonamente',
        ],
        usage: 'Din secțiunea Servicii, navigați la "Platforme" pentru a gestiona canalele de distribuție.',
    },
    {
        id: 'resources',
        title: '6. Resurse',
        url: '/resources',
        description: 'Modulul de Resurse permite inventarierea și gestionarea tuturor bunurilor asociației: instrumente muzicale, echipamente, săli de repetiții, partituri etc.',
        features: [
            'Inventar complet cu categorii, cantitate și status',
            'Filtrare după categorie și căutare după nume',
            'Alocare resurse către echipe sau membri',
            'Alerte pentru stoc redus',
            'Categorii personalizabile (slug generat automat)',
        ],
        usage: 'Accesați "Resurse" din meniu. Folosiți filtrul de categorii pentru a găsi rapid resursele dorite. Apăsați "Adaugă Resursă" pentru a înregistra un bun nou.',
    },
    {
        id: 'resources-categories',
        title: '6.1. Categorii Resurse',
        url: '/resources/categories',
        description: 'Gestionarea categoriilor de resurse. Slug-ul (identificatorul URL) se generează automat din numele categoriei.',
        features: [
            'Creare categorie nouă — doar numele este obligatoriu',
            'Editare și ștergere categorii (cu protecție dacă au resurse asociate)',
            'Slug generat automat, fără câmp manual',
        ],
        usage: 'Din pagina Resurse, navigați la "Categorii". Apăsați "Categorie Nouă" și completați doar numele.',
    },
    {
        id: 'employees',
        title: '7. HR - Angajați',
        url: '/employees',
        description: 'Modulul HR gestionează angajații asociației, cu informații complete despre fiecare membru al echipei.',
        features: [
            'Lista angajaților cu nume, funcție, departament și status (activ/inactiv)',
            'Profil detaliat pentru fiecare angajat',
            'Creare și editare date angajat',
        ],
        usage: 'Accesați "HR" din meniu. Lista principală arată toți angajații. Faceți click pe un angajat pentru detalii.',
    },
    {
        id: 'leaves',
        title: '7.1. Concedii',
        url: '/hr/leaves',
        description: 'Sub-modulul Concedii permite înregistrarea și aprobarea cererilor de concediu ale angajaților.',
        features: [
            'Lista cererilor de concediu cu status (în așteptare, aprobat, respins)',
            'Creare cerere nouă cu angajat, tip concediu, date început și sfârșit',
            'Flux de aprobare/respingere',
            'Filtrare după status',
        ],
        usage: 'Din secțiunea HR, navigați la "Concedii". Apăsați "Cerere Nouă" pentru a înregistra un concediu. Administratorii pot aproba sau respinge cereri direct din listă.',
    },
    {
        id: 'teams',
        title: '7.2. Echipe',
        url: '/teams',
        description: 'Gestionarea echipelor asociației cu alocare de membri.',
        features: [
            'Creare echipe cu nume și descriere',
            'Adăugare/eliminare membri în echipe',
            'Vizualizare componență echipă',
        ],
        usage: 'Accesați "Echipe" din secțiunea HR. Fiecare echipă afișează membrii curenți.',
    },
    {
        id: 'tasks',
        title: '8. Sarcini',
        url: '/tasks',
        description: 'Modulul de Sarcini oferă un sistem complet de task management cu priorități, categorii, termene limită și comentarii.',
        features: [
            'Lista sarcinilor cu filtrare după status, prioritate și categorie',
            'Statusuri: De făcut, În progres, Review, Finalizată, Anulată',
            'Priorități: Scăzută, Medie, Înaltă, Urgentă — cu culori distincte',
            'Atribuire responsabil și termen limită',
            'Sistem de comentarii pe fiecare sarcină',
        ],
        usage: 'Accesați "Sarcini" din meniu. Folosiți filtrele pentru a vedea sarcinile relevante. Apăsați "Sarcină Nouă" pentru a crea una.',
    },
    {
        id: 'tasks-kanban',
        title: '8.1. Kanban',
        url: '/tasks/kanban',
        description: 'Vizualizare Kanban a sarcinilor — organizate pe coloane după status.',
        features: [
            'Coloane vizuale: De făcut, În progres, Review, Finalizată',
            'Vedere de ansamblu rapidă asupra tuturor sarcinilor',
        ],
        usage: 'Din pagina Sarcini, apăsați butonul "Kanban" pentru a trece la vizualizarea pe coloane.',
    },
    {
        id: 'tasks-categories',
        title: '8.2. Categorii Sarcini',
        url: '/tasks/categories',
        description: 'Gestionarea categoriilor de sarcini cu culori personalizate.',
        features: [
            'Categorii predefinite: Administrativ, Comunicare, Financiar, Evenimente, IT, Urgent',
            'Creare categorii noi cu culoare personalizată',
            'Slug generat automat din nume',
        ],
        usage: 'Din Sarcini, navigați la "Categorii". Fiecare categorie poate avea o culoare distinctivă.',
    },
    {
        id: 'profile',
        title: '9. Profil Utilizator',
        url: '/profile',
        description: 'Pagina de profil permite fiecărui utilizator să-și gestioneze datele personale și parola.',
        features: [
            'Editare nume și email',
            'Schimbare parolă',
        ],
        usage: 'Faceți click pe numele dvs. din colțul din dreapta sus, apoi selectați "Profilul Meu".',
    },
    {
        id: 'users',
        title: '10. Gestionare Utilizatori (Admin)',
        url: '/users',
        description: 'Modulul de gestionare utilizatori este disponibil doar pentru administratori. Permite crearea și administrarea conturilor de acces.',
        features: [
            'Lista utilizatorilor cu rol și status',
            'Creare utilizator nou cu rol (admin sau user)',
            'Editare și dezactivare conturi',
        ],
        usage: 'Disponibil doar pentru administratori. Din meniul de profil, selectați "Gestionare Utilizatori".',
    },
];

async function generateGuide() {
    if (!fs.existsSync(SCREENSHOTS_DIR)) {
        fs.mkdirSync(SCREENSHOTS_DIR, { recursive: true });
    }

    console.log('Launching browser...');
    const browser = await puppeteer.launch({
        headless: 'new',
        args: ['--no-sandbox', '--disable-setuid-sandbox'],
        defaultViewport: { width: 1280, height: 800 },
    });

    const page = await browser.newPage();

    // Login
    console.log('Logging in...');
    await page.goto(`${BASE_URL}/login`, { waitUntil: 'domcontentloaded', timeout: 30000 });
    await new Promise(r => setTimeout(r, 2000));
    await page.type('input[name="email"], input[type="email"]', 'admin@asociatie.ro');
    await page.type('input[name="password"], input[type="password"]', 'password');
    await page.click('button[type="submit"]');
    await page.waitForNavigation({ waitUntil: 'domcontentloaded', timeout: 30000 });
    console.log('Logged in successfully.');

    // Take screenshots
    const screenshotPaths = {};
    for (const mod of MODULES) {
        console.log(`Capturing: ${mod.title} (${mod.url})...`);
        try {
            await page.goto(`${BASE_URL}${mod.url}`, { waitUntil: 'domcontentloaded', timeout: 30000 });
            await new Promise(r => setTimeout(r, 500)); // wait for animations
            const screenshotPath = path.join(SCREENSHOTS_DIR, `${mod.id}.png`);
            await page.screenshot({ path: screenshotPath, fullPage: false });
            screenshotPaths[mod.id] = screenshotPath;
        } catch (err) {
            console.warn(`  Warning: Could not capture ${mod.id}: ${err.message}`);
        }
    }

    // Also capture login page
    console.log('Capturing login page...');
    await page.goto(`${BASE_URL}/logout`, { waitUntil: 'domcontentloaded', timeout: 30000 }).catch(() => {});
    // POST logout via form
    try {
        await page.goto(`${BASE_URL}/login`, { waitUntil: 'domcontentloaded', timeout: 30000 });
        await new Promise(r => setTimeout(r, 500));
        const loginPath = path.join(SCREENSHOTS_DIR, 'login.png');
        await page.screenshot({ path: loginPath, fullPage: false });
        screenshotPaths['login'] = loginPath;
    } catch (err) {
        console.warn('Could not capture login page');
    }

    await browser.close();

    // Generate HTML for PDF
    console.log('Generating PDF...');

    const screenshotToBase64 = (id) => {
        const p = screenshotPaths[id];
        if (p && fs.existsSync(p)) {
            const data = fs.readFileSync(p);
            return `data:image/png;base64,${data.toString('base64')}`;
        }
        return null;
    };

    let modulesHtml = '';

    // Login section
    const loginImg = screenshotToBase64('login');
    modulesHtml += `
        <div class="module" style="page-break-before: always;">
            <h2>Autentificare</h2>
            <p>Pentru a accesa aplicația, navigați la adresa <strong>${BASE_URL}</strong>. Veți fi redirecționat automat la pagina de autentificare.</p>
            <p>Introduceți adresa de email și parola furnizate de administrator, apoi apăsați butonul <strong>"Autentificare"</strong>.</p>
            ${loginImg ? `<div class="screenshot"><img src="${loginImg}" alt="Pagina de autentificare" /></div>` : ''}
        </div>
    `;

    for (const mod of MODULES) {
        const img = screenshotToBase64(mod.id);
        const featuresHtml = mod.features.length > 0
            ? `<h3>Funcționalități</h3><ul>${mod.features.map(f => `<li>${f}</li>`).join('')}</ul>`
            : '';

        modulesHtml += `
            <div class="module" style="page-break-before: always;">
                <h2>${mod.title}</h2>
                <p class="description">${mod.description}</p>
                ${featuresHtml}
                <h3>Cum se utilizează</h3>
                <p>${mod.usage}</p>
                ${img ? `<div class="screenshot"><img src="${img}" alt="${mod.title}" /></div>` : '<p class="no-screenshot"><em>[Captură de ecran indisponibilă]</em></p>'}
            </div>
        `;
    }

    const html = `<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="utf-8">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 11pt;
            line-height: 1.6;
            color: #1f2937;
        }
        .cover {
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            color: white;
            padding: 60px;
        }
        .cover h1 {
            font-size: 36pt;
            margin-bottom: 16px;
            font-weight: 700;
        }
        .cover .subtitle {
            font-size: 16pt;
            opacity: 0.9;
            margin-bottom: 40px;
        }
        .cover .meta {
            font-size: 11pt;
            opacity: 0.8;
        }
        .toc {
            padding: 60px 50px;
            page-break-before: always;
        }
        .toc h2 {
            font-size: 20pt;
            color: #4f46e5;
            margin-bottom: 24px;
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 8px;
        }
        .toc ul {
            list-style: none;
            padding: 0;
        }
        .toc li {
            padding: 8px 0;
            border-bottom: 1px dotted #d1d5db;
            font-size: 12pt;
        }
        .toc li.sub {
            padding-left: 24px;
            font-size: 11pt;
            color: #6b7280;
        }
        .module {
            padding: 40px 50px;
        }
        .module h2 {
            font-size: 18pt;
            color: #4f46e5;
            margin-bottom: 12px;
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 6px;
        }
        .module h3 {
            font-size: 12pt;
            color: #374151;
            margin-top: 16px;
            margin-bottom: 8px;
        }
        .module .description {
            font-size: 11pt;
            color: #374151;
            margin-bottom: 8px;
        }
        .module ul {
            margin-left: 20px;
            margin-bottom: 12px;
        }
        .module li {
            margin-bottom: 4px;
        }
        .screenshot {
            margin-top: 16px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .screenshot img {
            width: 100%;
            display: block;
        }
        .no-screenshot {
            margin-top: 16px;
            padding: 20px;
            background: #f9fafb;
            border: 1px dashed #d1d5db;
            border-radius: 8px;
            text-align: center;
            color: #9ca3af;
        }
    </style>
</head>
<body>
    <!-- Cover Page -->
    <div class="cover">
        <h1>ERP Asociație</h1>
        <div class="subtitle">Ghid de Utilizare</div>
        <div class="meta">
            <p>Versiune: 1.0</p>
            <p>Data: ${new Date().toLocaleDateString('ro-RO', { year: 'numeric', month: 'long', day: 'numeric' })}</p>
        </div>
    </div>

    <!-- Table of Contents -->
    <div class="toc">
        <h2>Cuprins</h2>
        <ul>
            <li>Autentificare</li>
            ${MODULES.map(m => `<li class="${m.title.includes('.') ? 'sub' : ''}">${m.title}</li>`).join('\n            ')}
        </ul>
    </div>

    <!-- Modules -->
    ${modulesHtml}
</body>
</html>`;

    // Use Puppeteer to generate PDF from HTML
    const browser2 = await puppeteer.launch({
        headless: 'new',
        args: ['--no-sandbox'],
    });
    const pdfPage = await browser2.newPage();
    await pdfPage.setContent(html, { waitUntil: 'networkidle0' });
    await pdfPage.pdf({
        path: OUTPUT_PDF,
        format: 'A4',
        printBackground: true,
        margin: { top: '0', right: '0', bottom: '0', left: '0' },
    });
    await browser2.close();

    // Cleanup screenshots
    console.log('Cleaning up screenshots...');
    fs.rmSync(SCREENSHOTS_DIR, { recursive: true, force: true });

    console.log(`\nDone! PDF generated: ${OUTPUT_PDF}`);
}

generateGuide().catch(err => {
    console.error('Error:', err);
    process.exit(1);
});