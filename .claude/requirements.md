# ERP - Asociație Muzică Clasică
## Context
Aplicație ERP pentru o asociație culturală de muzică clasică din România.
Cadru legal: OG 26/2000 privind asociațiile și fundațiile, Codul Fiscal Romanian.
URL local: http://erp.local
Stack: Laravel, Inertia.js, MySQL, PHPUnit

---

## Module

### 1. Gestionare Sponsori și Susținători
Evidența completă a sponsorilor, contracte, contribuții, status plăți.

**Entități:**
- Sponsor/Susținător (persoană fizică sau juridică)
- Contract (număr, dată, valabilitate, tip)
- Contribuție (bănească sau în natură)
- Status plată (așteptare, parțial, finalizat)

**Fluxuri de business:**
1. Asociația primește o donație → se creează sponsorul
2. Se generează/atașează contractul de sponsorizare
3. Se înregistrează contribuția (bănească sau în natură)
4. Dacă e bănească → se verifică viramentul și suma
5. Se actualizează statusul plății
6. Sponsorul apare corect în evidențe cu istoricul complet

**Use-cases specifice muzică clasică:**
- Sponsorizare concert/festival
- Bursă pentru tineri muzicieni
- Donație instrument muzical
- Parteneriat educațional

---

### 2. Catalog Servicii și Platforme
Listarea și filtrarea soluțiilor, aplicațiilor și inițiativelor Asociației.

**Servicii oferite de o asociație culturală de muzică clasică (conform OG 26/2000):**
- Concerte și recitaluri publice
- Cursuri și masterclass-uri de muzică
- Festivaluri muzicale
- Parteneriate educaționale (școli, licee de muzică, conservatoare)
- Înregistrări și producții audio
- Bibliotecă de partituri și resurse muzicale
- Tabere muzicale

**Entități:**
- Serviciu (nume, descriere, categorie, status activ/inactiv)
- Platformă/Inițiativă (proiecte în derulare)
- Filtre (categorie, status, perioadă)

**Fluxuri de business:**
1. Se definește un serviciu nou (ex: Masterclass pian)
2. Se asociază cu o platformă/inițiativă
3. Se listează și filtrează în catalog
4. Se publică/arhivează serviciul

---

### 3. Resource Management
Evidența resurselor materiale și umane, planificare utilizare.

**Resurse materiale (inventar):**
- Instrumente muzicale (tip, marcă, serie, stare, locație, responsabil)
- Echipamente IT
- Echipamente audio-video pentru concerte
- Mobilier
- Săli de repetiție (disponibilitate, rezervări)
- Partituri și materiale muzicale

**Resurse umane (ca capacitate alocabilă):**
- Persoană (ore disponibile/săptămână, specializare)
- Alocare pe proiecte/evenimente
- Disponibilitate

**Fluxuri de business:**
1. Se înregistrează un echipament/instrument nou
2. Se atribuie unei locații și unui responsabil
3. Se urmărește starea (funcțional/defect/în reparație/împrumutat)
4. Se planifică utilizarea pentru un eveniment
5. Se înregistrează returnarea

---

### 4. Team Management
Structurarea echipei, roluri, responsabilități, performanță.

**Entități:**
- Membru (nume, rol, specializare instrument, tip: muzician/dirijor/administrativ/voluntar)
- Rol și responsabilități
- Performanță (evaluări, participări la evenimente)

**Fluxuri de business:**
1. Se adaugă un membru nou în echipă
2. I se atribuie rol și responsabilități
3. Se urmărește participarea la evenimente/proiecte
4. Se evaluează performanța
5. Se gestionează voluntarii separat de membrii permanenți

---

## Relații între module
- Un **Sponsor** poate finanța un **Serviciu** (concert, festival)
- Un **Serviciu** folosește **Resurse** (sală, instrumente, echipamente AV)
- Un **Serviciu** implică **Membri** din Team Management
- O **Resursă umană** din Resource Management = un **Membru** din Team Management (același om, perspective diferite: capacitate vs rol)
EOF