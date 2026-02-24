const puppeteer = require('puppeteer');
const fs = require('fs');
const path = require('path');

const BASE_URL = 'http://erp.local';
const SCREENSHOTS_DIR = path.join(__dirname, 'screenshots');
const OUTPUT_PDF = path.join(__dirname, 'Ghid_Utilizator_ERP.pdf');

// ─── Helpers ─────────────────────────────────────────────────────────────────

async function navigateTo(page, url) {
    await page.goto(`${BASE_URL}${url}`, { waitUntil: 'domcontentloaded', timeout: 30000 });
    await new Promise(r => setTimeout(r, 600));
}

async function scrollToText(page, text) {
    await page.evaluate((t) => {
        const el = Array.from(document.querySelectorAll('h2, h3, th, label, button'))
            .find(e => e.textContent.trim().includes(t));
        if (el) el.scrollIntoView({ behavior: 'instant', block: 'start' });
    }, text);
    await new Promise(r => setTimeout(r, 300));
}

async function clickButtonWithText(page, text) {
    await page.evaluate((t) => {
        const btn = Array.from(document.querySelectorAll('button'))
            .find(b => b.textContent.trim().includes(t));
        if (btn) btn.click();
    }, text);
    await new Promise(r => setTimeout(r, 700));
}

async function getFirstRecordPath(page, listUrl, linkPattern) {
    await navigateTo(page, listUrl);
    return await page.evaluate((pattern) => {
        const links = Array.from(document.querySelectorAll('a'));
        const link = links.find(a => new RegExp(pattern).test(a.pathname));
        return link ? link.pathname : null;
    }, linkPattern);
}

async function screenshot(page, id) {
    const p = path.join(SCREENSHOTS_DIR, `${id}.png`);
    await page.screenshot({ path: p, fullPage: false });
    return p;
}

// ─── Modules ──────────────────────────────────────────────────────────────────
// Fiecare modul poate conține:
//   captures: [{id, title, description, navigate(page), formFields:[]}]

const MODULES = [
    {
        id: 'dashboard',
        title: '1. Dashboard',
        url: '/dashboard',
        description: 'Dashboard-ul este pagina principală a aplicației ERP. Oferă o vedere de ansamblu asupra întregii activități a asociației.',
        features: [
            'Statistici generale: sponsori activi, contribuții totale, sarcini în progres, angajați, resurse',
            'Sarcini apropiate: lista sarcinilor cu termen limită apropiat, cu prioritatea și persoana responsabilă',
            'Contribuții recente: ultimele contribuții primite',
            'Alerte vizuale pentru sarcini întârziate sau resurse cu stoc redus',
        ],
        usage: 'Dashboard-ul se încarcă automat după autentificare. Faceți click pe orice card pentru a naviga direct la modulul respectiv.',
        captures: [],
    },

    // ── Sponsori ──────────────────────────────────────────────────────────────
    {
        id: 'sponsors',
        title: '2. Sponsori și Susținători',
        url: '/sponsors',
        description: 'Gestionarea completă a sponsorilor, partenerilor și donatorilor. Fiecare sponsor poate avea mai multe contacte, contracte și contribuții.',
        features: [
            'Filtrare după tip și căutare după nume',
            'Profil detaliat per sponsor cu contracte și contribuții',
            'Persoane de contact asociate fiecărui sponsor',
            'Protecție la ștergere: sponsorii cu contracte active nu pot fi șterși',
        ],
        usage: 'Accesați "Sponsori" din meniu. Apăsați "Adaugă Sponsor" pentru a crea unul nou. Click pe numele sponsorului pentru detalii.',
        captures: [
            {
                id: 'sponsors-create',
                title: 'Formular Creare Sponsor',
                description: 'Formularul de creare conține câmpurile de mai jos. Câmpurile marcate cu * sunt obligatorii.',
                navigate: async (page) => { await navigateTo(page, '/sponsors/create'); },
                formFields: [
                    { name: 'Nume *', description: 'Numele persoanei fizice sau al organizației sponsor.' },
                    { name: 'Email', description: 'Adresa de email principală pentru corespondență.' },
                    { name: 'Telefon', description: 'Numărul de telefon de contact.' },
                    { name: 'Tip Sponsor', description: 'Clasificarea sponsorului: Sponsor Principal, Partener, Donator, Susținător etc.' },
                    { name: 'Status', description: 'Activ (implicit) sau Inactiv. Sponsorii inactivi nu apar în dropdown-urile de selecție la creare contract.' },
                    { name: 'Companie', description: 'Numele companiei dacă sponsorul este o persoană juridică.' },
                    { name: 'Adresă / Oraș / Țară', description: 'Date de localizare ale sponsorului.' },
                    { name: 'Note', description: 'Observații interne despre sponsor.' },
                ],
            },
        ],
    },

    // ── Contracte ─────────────────────────────────────────────────────────────
    {
        id: 'contracts',
        title: '3. Contracte',
        url: '/contracts',
        description: 'Înregistrarea și urmărirea tuturor contractelor dintre asociație și sponsori. Include monitorizarea progresului și a termenelor.',
        features: [
            'Lista contractelor cu status, progres procentual și termen',
            'Bară de progres vizuală pentru fiecare contract',
            'Filtrare după status, tip și sponsor',
            'Încărcare document contract (PDF)',
        ],
        usage: 'Accesați "Contracte" din meniu. Faceți click pe un contract pentru detalii complete și document atașat.',
        captures: [
            {
                id: 'contracts-create',
                title: 'Formular Creare Contract',
                description: 'Formularul de creare a unui contract nou. Câmpurile marcate cu * sunt obligatorii.',
                navigate: async (page) => { await navigateTo(page, '/contracts/create'); },
                formFields: [
                    { name: 'Sponsor *', description: 'Selectați sponsorul din lista celor activi. Dacă sponsorul nu apare, verificați că are statusul "Activ" în modulul Sponsori.' },
                    { name: 'Număr Contract *', description: 'Identificatorul unic al contractului (ex: CTR-2026-0001). Trebuie să fie unic în sistem.' },
                    { name: 'Titlu *', description: 'Denumirea scurtă a contractului, afișată în liste.' },
                    { name: 'Tip *', description: 'Sponsorizare (bani sau bunuri furnizate de sponsor) sau Donație (contribuție fără contraprestație).' },
                    { name: 'Valoare Totală', description: 'Suma totală a contractului în moneda selectată.' },
                    { name: 'Monedă', description: 'RON (implicit), EUR sau USD.' },
                    { name: 'Dată Start *', description: 'Data de intrare în vigoare a contractului.' },
                    { name: 'Dată Sfârșit', description: 'Data de expirare. Lăsați gol pentru contracte pe durată nedeterminată.' },
                    { name: 'Status', description: 'Schiță, În așteptare semnătură, Activ, Finalizat, Anulat sau Expirat.' },
                    { name: 'Document Contract', description: 'Fișier PDF al contractului semnat. Opțional, dar recomandat.' },
                ],
            },
        ],
    },

    // ── Contribuții ───────────────────────────────────────────────────────────
    {
        id: 'contributions',
        title: '4. Contribuții',
        url: '/contributions',
        description: 'Gestionarea tuturor donațiilor, sponsorizărilor și contribuțiilor non-financiare primite de asociație.',
        features: [
            'Tipuri: Donație financiară, Sponsorizare, Voluntariat, Donație în natură',
            'Contribuțiile financiare necesită obligatoriu o sumă',
            'Asociere cu sponsor și contract',
            'Metode de plată: Transfer Bancar, Numerar, Card, PayPal',
        ],
        usage: 'Accesați "Contribuții". La creare, selectați tipul — câmpul "Sumă" devine obligatoriu automat pentru tipurile financiare.',
        captures: [
            {
                id: 'contributions-create',
                title: 'Formular Creare Contribuție',
                description: 'Câmpurile formularului de contribuție nouă.',
                navigate: async (page) => { await navigateTo(page, '/contributions/create'); },
                formFields: [
                    { name: 'Sponsor *', description: 'Sponsorul de la care provine contribuția.' },
                    { name: 'Tip Contribuție *', description: 'Selectați: Donație (financiar), Sponsorizare (financiar), Voluntariat (non-financiar) sau Donație în natură. Pentru tipurile financiare, câmpul Sumă devine obligatoriu.' },
                    { name: 'Sumă', description: 'Valoarea numerică a contribuției. Obligatorie pentru tipurile financiare (Donație, Sponsorizare).' },
                    { name: 'Monedă', description: 'RON, EUR sau USD.' },
                    { name: 'Dată Contribuție *', description: 'Data la care a fost primită contribuția.' },
                    { name: 'Contract', description: 'Contract asociat, dacă această contribuție face parte dintr-un contract existent.' },
                    { name: 'Metodă de Plată', description: 'Transfer Bancar, Numerar, Card sau PayPal. Relevant doar pentru contribuții financiare.' },
                    { name: 'Note', description: 'Observații suplimentare despre această contribuție.' },
                ],
            },
        ],
    },

    // ── Servicii ──────────────────────────────────────────────────────────────
    {
        id: 'services',
        title: '5. Servicii',
        url: '/services',
        description: 'Definirea și gestionarea serviciilor oferite de asociație (concerte, masterclass-uri, workshop-uri etc.).',
        features: [
            'Catalog de servicii cu nume, descriere și status',
            'Asociere cu platforme de distribuție',
        ],
        usage: 'Accesați "Servicii" din meniu. Apăsați "Adaugă Serviciu" pentru a defini un serviciu nou.',
        captures: [
            {
                id: 'services-create',
                title: 'Formular Creare Serviciu',
                description: 'Câmpurile formularului de creare serviciu nou.',
                navigate: async (page) => { await navigateTo(page, '/services/create'); },
                formFields: [
                    { name: 'Nume *', description: 'Denumirea serviciului (ex: Concert Simfonic, Masterclass Pian).' },
                    { name: 'Tip', description: 'Clasificarea serviciului: Intern (organizat de asociație) sau Extern (parteneriat).' },
                    { name: 'Status', description: 'Activ (disponibil) sau Inactiv.' },
                    { name: 'Cost', description: 'Costul de organizare sau prețul serviciului. Opțional.' },
                    { name: 'Monedă', description: 'RON, EUR sau USD.' },
                    { name: 'Descriere', description: 'Detalii despre ce include serviciul.' },
                    { name: 'Note', description: 'Observații interne.' },
                ],
            },
        ],
    },
    {
        id: 'platforms',
        title: '5.1. Platforme',
        url: '/platforms',
        description: 'Gestionarea canalelor de comunicare și distribuție (Facebook, Site web, YouTube etc.).',
        features: [
            'Lista platformelor cu nume și URL',
            'Asociere cu servicii și abonamente',
        ],
        usage: 'Din secțiunea Servicii, navigați la "Platforme".',
        captures: [
            {
                id: 'platforms-create',
                title: 'Formular Creare Platformă',
                description: 'Câmpurile formularului de creare platformă nouă.',
                navigate: async (page) => { await navigateTo(page, '/platforms/create'); },
                formFields: [
                    { name: 'Nume *', description: 'Denumirea platformei (ex: Facebook, Site Web, YouTube).' },
                    { name: 'Tip', description: 'Tipul canalului: Website, Social Media, Streaming, Email sau Altul.' },
                    { name: 'URL', description: 'Adresa web a platformei (ex: https://www.facebook.com/asociatie).' },
                    { name: 'Status', description: 'Activă sau Inactivă.' },
                    { name: 'Descriere', description: 'Detalii despre utilizarea platformei.' },
                    { name: 'Note', description: 'Observații interne.' },
                ],
            },
        ],
    },

    // ── Resurse ───────────────────────────────────────────────────────────────
    {
        id: 'resources',
        title: '6. Resurse',
        url: '/resources',
        description: 'Inventarierea și gestionarea bunurilor asociației: instrumente muzicale, echipamente, săli de repetiții, partituri etc.',
        features: [
            'Inventar cu categorii, cantitate și status',
            'Filtrare după categorie și căutare după nume',
            'Alerte pentru stoc redus',
            'Categorii personalizabile cu slug generat automat',
        ],
        usage: 'Accesați "Resurse" din meniu. Apăsați "Adaugă Resursă" pentru a înregistra un bun nou.',
        captures: [
            {
                id: 'resources-create',
                title: 'Formular Adăugare Resursă',
                description: 'Câmpurile formularului de adăugare resursă.',
                navigate: async (page) => { await navigateTo(page, '/resources/create'); },
                formFields: [
                    { name: 'Nume *', description: 'Denumirea resursei (ex: Vioară 4/4, Microfon Shure SM58).' },
                    { name: 'Categorie', description: 'Categoria din care face parte resursa. Categoriile se gestionează separat din meniul "Categorii".' },
                    { name: 'Cantitate *', description: 'Numărul de unități disponibile.' },
                    { name: 'Status', description: 'Disponibil, În uz, În reparație sau Casat.' },
                    { name: 'Descriere', description: 'Detalii suplimentare despre resursă (stare, caracteristici tehnice).' },
                ],
            },
        ],
    },
    {
        id: 'resources-categories',
        title: '6.1. Categorii Resurse',
        url: '/resources/categories',
        description: 'Gestionarea categoriilor de resurse. Slug-ul se generează automat din numele categoriei.',
        features: [
            'Creare categorie — doar numele este obligatoriu',
            'Ștergere protejată dacă există resurse asociate',
        ],
        usage: 'Din pagina Resurse, navigați la "Categorii". Apăsați "Categorie Nouă" pentru a deschide formularul.',
        captures: [
            {
                id: 'resources-categories-modal',
                title: 'Formular Categorie Resursă (modal)',
                description: 'Apăsați "Categorie Nouă" pentru a deschide formularul. Câmpurile disponibile:',
                navigate: async (page) => {
                    await navigateTo(page, '/resources/categories');
                    await clickButtonWithText(page, 'Categorie');
                },
                formFields: [
                    { name: 'Nume *', description: 'Denumirea categoriei (ex: Instrumente cu Coarde, Echipamente Audio). Slug-ul URL se generează automat din nume.' },
                    { name: 'Categorie Părinte', description: 'Dacă această categorie este o sub-categorie, selectați categoria-părinte.' },
                    { name: 'Activă', description: 'Bifați pentru a face categoria disponibilă la adăugarea resurselor.' },
                    { name: 'Descriere', description: 'Descriere opțională a categoriei.' },
                ],
            },
        ],
    },

    // ── HR ────────────────────────────────────────────────────────────────────
    {
        id: 'employees',
        title: '7. HR - Angajați',
        url: '/employees',
        description: 'Gestionarea angajaților, voluntarilor și contractorilor asociației.',
        features: [
            'Profil detaliat per angajat cu informații de contact, tip, status și echipă',
            'Tipuri: Angajat, Voluntar, Contractor',
            'Statusuri: Activ, Inactiv, Concediu',
        ],
        usage: 'Accesați "HR" din meniu. Click pe un angajat pentru profilul complet.',
        captures: [
            {
                id: 'employees-create',
                title: 'Formular Creare Angajat',
                description: 'Câmpurile formularului de creare angajat nou.',
                navigate: async (page) => { await navigateTo(page, '/employees/create'); },
                formFields: [
                    { name: 'Prenume *', description: 'Prenumele angajatului.' },
                    { name: 'Nume *', description: 'Numele de familie al angajatului.' },
                    { name: 'Email *', description: 'Adresa de email (trebuie să fie unică în sistem).' },
                    { name: 'Telefon', description: 'Număr de telefon de contact.' },
                    { name: 'Tip *', description: 'Angajat (contract de muncă), Voluntar (fără remunerație) sau Contractor (colaborator extern).' },
                    { name: 'Funcție', description: 'Titlul postului ocupat (ex: Violonist, Manager Proiecte).' },
                    { name: 'Tip Contract', description: 'Normă întreagă, Normă parțială, Voluntariat sau Proiect.' },
                    { name: 'Data Angajării', description: 'Data la care angajatul a intrat în organizație.' },
                    { name: 'Status', description: 'Activ (implicit), Inactiv sau Concediu.' },
                ],
            },
        ],
    },

    // ── Evaluări ──────────────────────────────────────────────────────────────
    {
        id: 'performance-reviews',
        title: '7.1. Evaluări de Performanță',
        url: null,
        description: 'Urmărirea performanței angajaților prin evaluări periodice. Secțiunea se găsește în profilul fiecărui angajat.',
        features: [
            'Evaluări periodice (Q1, Q2, semestru, an)',
            'Rating de la 1 (Nesatisfăcător) la 5 (Excelent)',
            'Câmpuri: Puncte Forte, Zone de Îmbunătățit, Obiective, Comentarii',
            'Statusuri: Schiță și Confirmată',
        ],
        usage: 'Din profilul angajatului, derulați la secțiunea "Evaluări de Performanță". Apăsați butonul "Adaugă Evaluare" pentru a deschide formularul.',
        captures: [
            {
                id: 'performance-reviews-section',
                title: 'Secțiunea Evaluări în profilul angajatului',
                description: 'Butonul "Adaugă Evaluare" se află în dreapta titlului secțiunii. Lista evaluărilor existente apare mai jos.',
                navigate: async (page) => {
                    const empPath = await getFirstRecordPath(page, '/employees', '/employees/\\d+$');
                    if (empPath) {
                        await navigateTo(page, empPath);
                        await scrollToText(page, 'Evaluări de Performanță');
                    } else {
                        await navigateTo(page, '/employees');
                    }
                },
                formFields: [],
            },
            {
                id: 'performance-reviews-modal',
                title: 'Formular Adăugare Evaluare (modal)',
                description: 'După apăsarea butonului "Adaugă Evaluare" se deschide un formular modal cu câmpurile de mai jos.',
                navigate: async (page) => {
                    const empPath = await getFirstRecordPath(page, '/employees', '/employees/\\d+$');
                    if (empPath) {
                        await navigateTo(page, empPath);
                        await scrollToText(page, 'Evaluări de Performanță');
                        await clickButtonWithText(page, 'Adaugă Evaluare');
                    }
                },
                formFields: [
                    { name: 'Perioadă *', description: 'Intervalul evaluat, introdus liber (ex: Q1 2025, Semestrul 1 2025, An 2025).' },
                    { name: 'Dată Evaluare *', description: 'Data la care a avut loc evaluarea.' },
                    { name: 'Rating (1-5)', description: '1 = Nesatisfăcător, 2 = Sub așteptări, 3 = Satisfăcător, 4 = Peste așteptări, 5 = Excelent. Câmp opțional.' },
                    { name: 'Status *', description: 'Schiță — evaluare în lucru, nedefinitivată. Confirmată — angajatul a luat la cunoștință evaluarea.' },
                    { name: 'Puncte Forte', description: 'Aspectele pozitive ale activității angajatului în perioada evaluată.' },
                    { name: 'Zone de Îmbunătățit', description: 'Aspectele care necesită dezvoltare sau corectare.' },
                    { name: 'Obiective', description: 'Obiectivele stabilite pentru perioada următoare.' },
                    { name: 'Comentarii', description: 'Observații generale suplimentare ale evaluatorului.' },
                ],
            },
        ],
    },

    // ── Echipe ────────────────────────────────────────────────────────────────
    {
        id: 'teams',
        title: '7.2. Echipe',
        url: '/teams',
        description: 'Gestionarea echipelor cu structură ierarhică și alocare de membri.',
        features: [
            'Ierarhie: echipe-părinte și sub-echipe',
            'Lider de echipă',
            'Adăugare/eliminare membri cu rol și dată',
            'Activare/dezactivare echipe',
        ],
        usage: 'Accesați "Echipe" din meniu. Apăsați "Adaugă Echipă" pentru a crea una nouă.',
        captures: [
            {
                id: 'teams-create',
                title: 'Formular Creare Echipă',
                description: 'Câmpurile formularului de creare echipă.',
                navigate: async (page) => { await navigateTo(page, '/teams/create'); },
                formFields: [
                    { name: 'Nume *', description: 'Denumirea echipei (ex: Orchestră, Cor, Echipă Administrativă).' },
                    { name: 'Descriere', description: 'Scurtă descriere a rolului echipei în organizație.' },
                    { name: 'Echipă Părinte', description: 'Dacă această echipă face parte dintr-o structură mai mare, selectați echipa-părinte. Lăsați gol pentru echipe de nivel superior.' },
                    { name: 'Lider', description: 'Angajatul activ care conduce echipa. Opțional.' },
                    { name: 'Activă', description: 'Bifați pentru a face echipa activă. Echipele inactive nu apar în dropdown-urile de selecție.' },
                ],
            },
            {
                id: 'teams-add-member',
                title: 'Adăugare Membru în Echipă',
                description: 'Din pagina unei echipe, butonul "Adaugă Membru" deschide formularul de mai jos.',
                navigate: async (page) => {
                    const teamPath = await getFirstRecordPath(page, '/teams', '/teams/\\d+$');
                    if (teamPath) {
                        await navigateTo(page, teamPath);
                        await scrollToText(page, 'Membri');
                        await clickButtonWithText(page, 'Adaugă Membru');
                    } else {
                        await navigateTo(page, '/teams');
                    }
                },
                formFields: [
                    { name: 'Angajat *', description: 'Selectați angajatul activ de adăugat. Sunt afișați doar angajații care nu sunt deja membri ai echipei.' },
                    { name: 'Rol în echipă', description: 'Rolul specific al membrului în această echipă (ex: Prim Violonist, Dirijor Asistent). Opțional.' },
                ],
            },
        ],
    },

    // ── Sarcini ───────────────────────────────────────────────────────────────
    {
        id: 'tasks',
        title: '8. Sarcini',
        url: '/tasks',
        description: 'Sistem complet de task management cu priorități, categorii, termene, comentarii și urmărire timp.',
        features: [
            'Statusuri: De făcut, În progres, Review, Finalizată, Anulată',
            'Priorități: Scăzută, Medie, Înaltă, Urgentă',
            'Atribuire responsabil și echipă',
            'Sub-sarcini, comentarii, atașamente',
            'Urmărire timp lucrat',
        ],
        usage: 'Accesați "Sarcini" din meniu. Apăsați "Sarcină Nouă" pentru a crea una.',
        captures: [
            {
                id: 'tasks-create',
                title: 'Formular Creare Sarcină',
                description: 'Câmpurile formularului de creare sarcină nouă.',
                navigate: async (page) => { await navigateTo(page, '/tasks/create'); },
                formFields: [
                    { name: 'Titlu *', description: 'Denumirea scurtă și clară a sarcinii.' },
                    { name: 'Descriere', description: 'Detalii extinse despre ce trebuie realizat.' },
                    { name: 'Categorie', description: 'Categoria sarcinii (Administrativ, Financiar, Evenimente etc.). Se gestionează din "Categorii Sarcini".' },
                    { name: 'Atribuit', description: 'Angajatul responsabil de executarea sarcinii.' },
                    { name: 'Echipă', description: 'Echipa căreia îi aparține sarcina. Opțional.' },
                    { name: 'Prioritate *', description: 'Scăzută, Medie, Înaltă sau Urgentă. Influențează ordinea de afișare și marcajul vizual.' },
                    { name: 'Status *', description: 'Starea curentă: De făcut (implicit), În progres, Review, Finalizată.' },
                    { name: 'Data Start', description: 'Data de când poate fi începută sarcina.' },
                    { name: 'Termen Limită', description: 'Data până la care trebuie finalizată. Dacă este depășită, sarcina apare marcată ca întârziată.' },
                    { name: 'Ore Estimate', description: 'Estimarea efortului în ore. Folosit pentru comparație cu orele reale înregistrate.' },
                    { name: 'Sarcină Părinte', description: 'Dacă această sarcină este o sub-sarcină, selectați sarcina-părinte. Sub-sarcinile apar grupate în pagina sarcinii-părinte.' },
                ],
            },
        ],
    },
    {
        id: 'tasks-kanban',
        title: '8.1. Kanban',
        url: '/tasks/kanban',
        description: 'Vizualizare Kanban a sarcinilor — organizate pe coloane după status.',
        features: [
            'Coloane: De făcut, În progres, Review, Finalizată',
            'Vedere de ansamblu rapidă',
        ],
        usage: 'Din pagina Sarcini, apăsați "Kanban".',
        captures: [],
    },

    // ── Time Tracking ─────────────────────────────────────────────────────────
    {
        id: 'tasks-time',
        title: '8.2. Înregistrare Timp',
        url: null,
        description: 'Fiecare sarcină permite înregistrarea intervalelor de timp lucrat. Secțiunea se găsește în pagina de detalii a sarcinii.',
        features: [
            'Adăugare intervale start/sfârșit',
            'Durata în minute calculată automat',
            'Total timp acumulat vizibil per sarcină',
            'Ștergere intrări greșite',
        ],
        usage: 'Deschideți o sarcină din listă (click pe titlu). Derulați la secțiunea "Timp Înregistrat" din pagina de detalii.',
        captures: [
            {
                id: 'tasks-time-section',
                title: 'Secțiunea "Timp Înregistrat" din pagina sarcinii',
                description: 'Butonul "Adaugă" se află în dreapta titlului secțiunii. Lista înregistrărilor existente apare în tabelul de mai jos, cu ora start, ora sfârșit, durata calculată automat și utilizatorul care a înregistrat.',
                navigate: async (page) => {
                    const taskPath = await getFirstRecordPath(page, '/tasks', '/tasks/\\d+$');
                    if (taskPath) {
                        await navigateTo(page, taskPath);
                        await scrollToText(page, 'Timp');
                    } else {
                        await navigateTo(page, '/tasks');
                    }
                },
                formFields: [],
            },
            {
                id: 'tasks-time-form',
                title: 'Formular Adăugare Timp',
                description: 'Apăsați butonul "Adaugă" din secțiunea "Timp Înregistrat" pentru a înregistra un interval de lucru. Câmpurile disponibile sunt:',
                navigate: async (page) => {
                    const taskPath = await getFirstRecordPath(page, '/tasks', '/tasks/\\d+$');
                    if (taskPath) {
                        await navigateTo(page, taskPath);
                        await scrollToText(page, 'Timp');
                        await clickButtonWithText(page, 'Adaugă');
                    } else {
                        await navigateTo(page, '/tasks');
                    }
                },
                formFields: [
                    { name: 'Dată și Oră Start *', description: 'Momentul la care ați început lucrul la această sarcină. Format: ZZ/LL/AAAA HH:MM.' },
                    { name: 'Dată și Oră Sfârșit *', description: 'Momentul la care ați terminat. Trebuie să fie după ora de start. Durata în minute se calculează automat.' },
                    { name: 'Descriere', description: 'Ce anume ați lucrat în acest interval. Opțional, dar util pentru urmărire detaliată.' },
                ],
            },
        ],
    },

    {
        id: 'tasks-categories',
        title: '8.3. Categorii Sarcini',
        url: '/tasks/categories',
        description: 'Gestionarea categoriilor de sarcini cu culori personalizate.',
        features: [
            'Categorii predefinite: Administrativ, Comunicare, Financiar, Evenimente, IT, Urgent',
            'Creare categorii noi cu culoare personalizată',
            'Slug generat automat din nume',
        ],
        usage: 'Din Sarcini, navigați la "Categorii". Apăsați "Categorie Nouă" pentru a deschide formularul.',
        captures: [
            {
                id: 'tasks-categories-modal',
                title: 'Formular Categorie Sarcină (modal)',
                description: 'Apăsați "Categorie Nouă" pentru a deschide formularul. Câmpurile disponibile:',
                navigate: async (page) => {
                    await navigateTo(page, '/tasks/categories');
                    await clickButtonWithText(page, 'Categorie');
                },
                formFields: [
                    { name: 'Nume *', description: 'Denumirea categoriei (ex: Administrativ, Evenimente, Financiar). Slug-ul se generează automat.' },
                    { name: 'Culoare', description: 'Culoare hex pentru identificare vizuală în liste și Kanban (ex: #6B7280). Se poate introduce direct sau alege din color picker.' },
                    { name: 'Activă', description: 'Bifați pentru a face categoria disponibilă la crearea sarcinilor.' },
                    { name: 'Descriere', description: 'Descriere opțională a tipului de sarcini din această categorie.' },
                ],
            },
        ],
    },

    // ── Profil & Admin ────────────────────────────────────────────────────────
    {
        id: 'profile',
        title: '9. Profil Utilizator',
        url: '/profile',
        description: 'Fiecare utilizator își poate gestiona datele personale și parola din această pagină.',
        features: [
            'Editare nume și email',
            'Schimbare parolă',
        ],
        usage: 'Click pe numele dvs. din colțul din dreapta sus, apoi "Profilul Meu".',
        captures: [],
    },
    {
        id: 'users',
        title: '10. Gestionare Utilizatori (Admin)',
        url: '/users',
        description: 'Disponibil doar pentru administratori. Permite crearea și administrarea conturilor de acces în sistem.',
        features: [
            'Lista utilizatorilor cu rol și status',
            'Creare utilizator cu rol: admin sau user',
            'Editare și dezactivare conturi',
        ],
        usage: 'Disponibil doar administratorilor. Din meniul de profil, selectați "Gestionare Utilizatori".',
        captures: [],
    },
];

// ─── Main ─────────────────────────────────────────────────────────────────────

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

    // Capture login page BEFORE autentificare
    console.log('Capturing login page...');
    await page.goto(`${BASE_URL}/login`, { waitUntil: 'domcontentloaded', timeout: 30000 });
    await new Promise(r => setTimeout(r, 800));
    const loginScreenshot = await screenshot(page, 'login');

    // Login
    console.log('Logging in...');
    await page.type('input[name="email"], input[type="email"]', 'admin@asociatie.ro');
    await page.type('input[name="password"], input[type="password"]', 'password');
    await page.click('button[type="submit"]');
    await page.waitForNavigation({ waitUntil: 'domcontentloaded', timeout: 30000 });
    console.log('Logged in.');

    // Capture all modules
    const screenshotMap = { login: loginScreenshot };

    for (const mod of MODULES) {
        // Main page screenshot
        if (mod.url) {
            console.log(`Capturing: ${mod.title}...`);
            try {
                await navigateTo(page, mod.url);
                screenshotMap[mod.id] = await screenshot(page, mod.id);
            } catch (err) {
                console.warn(`  Warning: ${mod.id}: ${err.message}`);
            }
        }

        // Additional captures (forms, sections, modals)
        for (const cap of (mod.captures || [])) {
            console.log(`  Capturing form: ${cap.title}...`);
            try {
                await cap.navigate(page);
                screenshotMap[cap.id] = await screenshot(page, cap.id);
            } catch (err) {
                console.warn(`  Warning: ${cap.id}: ${err.message}`);
            }
        }
    }

    await browser.close();

    // ─── Build HTML ────────────────────────────────────────────────────────────

    console.log('Generating PDF...');

    const toBase64 = (id) => {
        const p = screenshotMap[id];
        if (p && fs.existsSync(p)) {
            return `data:image/png;base64,${fs.readFileSync(p).toString('base64')}`;
        }
        return null;
    };

    const imgHtml = (id, alt) => {
        const src = toBase64(id);
        return src
            ? `<div class="screenshot"><img src="${src}" alt="${alt}" /></div>`
            : `<div class="no-screenshot"><em>[Captură indisponibilă]</em></div>`;
    };

    const fieldsHtml = (fields) => {
        if (!fields || fields.length === 0) return '';
        return `
            <div class="form-fields">
                <h4>Câmpurile formularului</h4>
                <table>
                    <thead><tr><th>Câmp</th><th>Descriere</th></tr></thead>
                    <tbody>
                        ${fields.map(f => `
                            <tr>
                                <td class="field-name">${f.name}</td>
                                <td>${f.description}</td>
                            </tr>
                        `).join('')}
                    </tbody>
                </table>
            </div>
        `;
    };

    // Login section
    let modulesHtml = `
        <div class="module" style="page-break-before: always;">
            <h2>Autentificare</h2>
            <p>Navigați la <strong>${BASE_URL}</strong>. Veți fi redirecționat automat la pagina de autentificare.</p>
            <p>Introduceți adresa de email și parola furnizate de administrator, apoi apăsați <strong>"Autentificare"</strong>.</p>
            ${imgHtml('login', 'Pagina de autentificare')}
        </div>
    `;

    for (const mod of MODULES) {
        const featuresHtml = mod.features.length > 0
            ? `<h3>Funcționalități</h3><ul>${mod.features.map(f => `<li>${f}</li>`).join('')}</ul>`
            : '';

        const capturesHtml = (mod.captures || []).map(cap => `
            <div class="subsection">
                <h3>${cap.title}</h3>
                <p>${cap.description}</p>
                ${imgHtml(cap.id, cap.title)}
                ${fieldsHtml(cap.formFields)}
            </div>
        `).join('');

        modulesHtml += `
            <div class="module" style="page-break-before: always;">
                <h2>${mod.title}</h2>
                <p class="description">${mod.description}</p>
                ${featuresHtml}
                <h3>Cum se utilizează</h3>
                <p>${mod.usage}</p>
                ${mod.url ? imgHtml(mod.id, mod.title) : ''}
                ${capturesHtml}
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
        .cover h1 { font-size: 36pt; margin-bottom: 16px; font-weight: 700; }
        .cover .subtitle { font-size: 16pt; opacity: 0.9; margin-bottom: 40px; }
        .cover .meta { font-size: 11pt; opacity: 0.8; }
        .toc { padding: 60px 50px; page-break-before: always; }
        .toc h2 { font-size: 20pt; color: #4f46e5; margin-bottom: 24px; border-bottom: 2px solid #e5e7eb; padding-bottom: 8px; }
        .toc ul { list-style: none; padding: 0; }
        .toc li { padding: 8px 0; border-bottom: 1px dotted #d1d5db; font-size: 12pt; }
        .toc li.sub { padding-left: 24px; font-size: 11pt; color: #6b7280; }
        .module { padding: 40px 50px; }
        .module h2 { font-size: 18pt; color: #4f46e5; margin-bottom: 12px; border-bottom: 2px solid #e5e7eb; padding-bottom: 6px; }
        .module h3 { font-size: 12pt; color: #374151; margin-top: 16px; margin-bottom: 8px; }
        .module .description { font-size: 11pt; color: #374151; margin-bottom: 8px; }
        .module ul { margin-left: 20px; margin-bottom: 12px; }
        .module li { margin-bottom: 4px; }
        .subsection { margin-top: 24px; padding-top: 16px; border-top: 1px solid #e5e7eb; }
        .subsection h3 { font-size: 13pt; color: #4f46e5; margin-bottom: 8px; }
        .form-fields { margin-top: 16px; }
        .form-fields h4 { font-size: 11pt; color: #374151; margin-bottom: 8px; font-weight: 600; }
        .form-fields table { width: 100%; border-collapse: collapse; font-size: 10pt; }
        .form-fields th { background: #f3f4f6; text-align: left; padding: 8px 10px; border: 1px solid #e5e7eb; color: #374151; font-weight: 600; }
        .form-fields td { padding: 7px 10px; border: 1px solid #e5e7eb; vertical-align: top; }
        .form-fields .field-name { font-weight: 600; white-space: nowrap; color: #1f2937; width: 30%; }
        .form-fields tr:nth-child(even) td { background: #f9fafb; }
        .screenshot { margin-top: 16px; border: 1px solid #d1d5db; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .screenshot img { width: 100%; display: block; }
        .no-screenshot { margin-top: 16px; padding: 20px; background: #f9fafb; border: 1px dashed #d1d5db; border-radius: 8px; text-align: center; color: #9ca3af; }
    </style>
</head>
<body>
    <div class="cover">
        <h1>ERP Asociație</h1>
        <div class="subtitle">Ghid de Utilizare</div>
        <div class="meta">
            <p>Versiune: 1.0</p>
            <p>Data: ${new Date().toLocaleDateString('ro-RO', { year: 'numeric', month: 'long', day: 'numeric' })}</p>
            <p style="margin-top: 40px; font-size: 10pt; opacity: 0.7;">Elaborat de</p>
            <p style="font-size: 13pt; font-weight: 600; opacity: 0.95;">UDRAM Software SRL</p>
        </div>
    </div>

    <div class="toc">
        <h2>Cuprins</h2>
        <ul>
            <li>Autentificare</li>
            ${MODULES.map(m => `<li class="${m.title.match(/^\d+\.\d+/) ? 'sub' : ''}">${m.title}</li>`).join('\n            ')}
        </ul>
    </div>

    ${modulesHtml}
</body>
</html>`;

    const browser2 = await puppeteer.launch({ headless: 'new', args: ['--no-sandbox'] });
    const pdfPage = await browser2.newPage();
    await pdfPage.setContent(html, { waitUntil: 'networkidle0' });
    await pdfPage.pdf({
        path: OUTPUT_PDF,
        format: 'A4',
        printBackground: true,
        margin: { top: '0', right: '0', bottom: '0', left: '0' },
    });
    await browser2.close();

    fs.rmSync(SCREENSHOTS_DIR, { recursive: true, force: true });
    console.log(`\nDone! PDF generat: ${OUTPUT_PDF}`);
}

generateGuide().catch(err => {
    console.error('Error:', err);
    process.exit(1);
});