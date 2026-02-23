# RAPORT DE TESTARE CLIENT -- Dl. Ionescu, Presedinte Asociatie Muzica Clasica

**Data:** 19 februarie 2026
**Aplicatie:** ERP ASMC (http://erp.local)
**Testat de:** Dl. Ionescu (client non-tehnic)
**Versiune testata:** Commit f98af49 (main)

---

## REZUMAT EXECUTIV

Aplicatia este in stare buna de functionare pentru modulele principale. Am reusit sa parcurg fluxul complet de la crearea unui sponsor (Fundatia Mozart) pana la inregistrarea contractului, contributiei si contactului de legatura -- totul a functionat corect. Am gasit insa 3 pagini care nu se deschid deloc (eroare), cateva lipsuri fata de ce am cerut in specificatii, si cateva imbunatatiri necesare.

**Nota generala: 7.5/10** -- Buna baza, dar lipsesc cateva lucruri esentiale pentru o asociatie de muzica clasica.

---

## I. CE FUNCTIONEAZA CORECT

### 1. Dashboard
- Se incarca rapid cu statistici corecte (sponsori, contributii, sarcini, angajati, resurse)
- Afiseaza sarcinile recente si contributiile recente
- Statisticile se actualizeaza corect dupa adaugarea de date noi

### 2. Modulul Sponsori si Sustinatori
**Status: ACCEPTAT cu observatii**

- **Listare:** Functioneaza cu paginare. Se vad toti sponsorii cu tipul lor de sustinator si contactele.
- **Creare:** Am creat "Fundatia Mozart pentru Arta Clasica" ca Sponsor Principal -- a mers perfect.
- **Vizualizare:** Pagina de detalii arata sponsorul cu contacte, contracte si contributii intr-un singur loc. Excelent.
- **Editare:** Am actualizat emailul, site-ul si notele -- totul salvat corect.
- **Stergere:** Functioneaza (soft delete cu cascada).
- **Contacte:** Am adaugat un contact (Ana Maria Popescu, Director Executiv) la sponsor -- functioneaza.
- **Cautare:** Cautarea dupa "Mozart" a returnat exact sponsorul corect.
- **Filtrare dupa tip:** Filtrarea dupa "Sponsor Principal" a afisat corect 3 sponsori.
- **Filtrare dupa status:** Functioneaza.

### 3. Modulul Contracte
**Status: ACCEPTAT cu observatii**

- **Listare:** Afiseaza contractele cu sponsorul asociat, valoare, progres de plata (47.3% din 20,000 EUR).
- **Creare:** Am creat "Contract Sponsorizare Concert de Craciun 2026" cu 4 rate trimestriale -- a mers. Numarul de contract se genereaza automat (CTR-2026-0002), dar trebuie trimis manual in formular.
- **Vizualizare:** Afiseaza detalii contract, sponsor, contributii asociate, progres plata.
- **Editare:** Functioneaza cu toti sponsorii disponibili in dropdown.
- **Atasare document:** Exista camp document_path, vad ca s-a atasat un PDF.

### 4. Modulul Contributii
**Status: ACCEPTAT cu observatii**

- **Listare:** Afiseaza contributiile cu sponsor, tip, metoda de plata, status. Are si totaluri (received: 19,450 EUR, pending: 1,000 EUR).
- **Creare:** Am creat contributia de 3,750 EUR prima rata la contractul nou -- a mers.
- **Vizualizare:** Afiseaza detalii complete.
- **Editare:** Functioneaza cu toate dropdown-urile populate.
- **Filtrare dupa status:** "pending" a returnat corect 2 contributii in asteptare.
- **Tipuri contributii:** Donatie, Sponsorizare, Voluntariat.

### 5. Modulul Servicii (Catalog)
**Status: ACCEPTAT**

- **Listare:** Afiseaza serviciile cu tip (internal/external), status, numar de abonamente.
- **Creare:** Am creat "Masterclass Pian - Maria Joao Pires" cu cost 5,000 EUR -- a mers.
- **Vizualizare:** Afiseaza serviciul cu abonamentele asociate.
- **Editare:** Functioneaza.

### 6. Modulul Platforme
**Status: ACCEPTAT**

- **Listare, Creare, Vizualizare, Editare:** Toate functioneaza.
- Exista platforme: Site, Facebook cu abonamente (Google Maps API).

### 7. Modulul Abonamente (Subscriptions)
**Status: ACCEPTAT**

- **Listare:** Afiseaza abonamentele cu statistici (cost lunar, cost anual).
- **Creare, Editare:** Functioneaza cu dropdown-uri pentru servicii si platforme.

### 8. Modulul Resurse (Resource Management)
**Status: PARTIAL ACCEPTAT**

- **Listare:** Functioneaza cu categorii si statistici (total, stoc redus, in folosinta).
- **Creare:** Am creat "Pian Steinway Model D" (PIAN-STW-D) cu serie, locatie si descriere -- a mers.
- **Vizualizare:** Afiseaza resursa cu alocari.
- **Editare:** Functioneaza.
- **Filtrare dupa categorie:** Functioneaza (IT a returnat 2 echipamente).
- **Cautare:** "Steinway" a returnat exact pianul.

### 9. Modulul HR -- Angajati
**Status: ACCEPTAT**

- **Listare:** Afiseaza angajatii cu echipa primara si pozitia.
- **Creare:** Am creat "Maria Constantinescu" ca Dirijor -- a mers.
- **Vizualizare:** Afiseaza angajatul cu echipele, evaluari, concedii.
- **Editare:** Functioneaza cu dropdown echipe.

### 10. Modulul HR -- Echipe
**Status: ACCEPTAT**

- **Listare:** Afiseaza echipele cu lider si numar de membri activi.
- **Creare:** Am creat echipa "Orchestra" cu lider si descriere -- a mers.
- **Vizualizare:** Afiseaza membrii echipei, liderul, sub-echipe, sarcini.
- **Editare:** Functioneaza.

### 11. Modulul Sarcini (Tasks)
**Status: ACCEPTAT**

- **Listare:** Functioneaza cu categorii, prioritati, asignatari.
- **Creare:** Am creat sarcina "Organizare Concert de Craciun 2026" cu prioritate high -- a mers.
- **Kanban:** Pagina Kanban functioneaza -- afiseaza sarcinile pe coloane de status.
- **Vizualizare:** Afiseaza detalii cu sub-sarcini, comentarii, atasamente.
- **Editare:** Functioneaza.

### 12. Modulul Profil si Utilizatori
**Status: ACCEPTAT**

- **Profil:** Pagina de editare profil functioneaza.
- **Utilizatori (admin):** Listare si creare functioneaza.

---

## II. CE NU FUNCTIONEAZA (ERORI)

### [E1] Pagina de Concedii (HR/Leaves) -- EROARE CRITICA
- **URL:** http://erp.local/hr/leaves
- **Ce am facut:** Am dat click pe legatura de concedii din meniul HR
- **Ce s-a intamplat:** Pagina alba cu eroare tehnica. Apare un mesaj lung cu "Unable to locate file in Vite manifest: resources/js/Pages/HR/Leaves/Index.vue"
- **Impact:** Nu pot gestiona concediile angajatilor deloc

### [E2] Pagina de Categorii Resurse -- EROARE
- **URL:** http://erp.local/resources/categories
- **Ce am facut:** Am accesat pagina de categorii din modulul Resurse
- **Ce s-a intamplat:** Aceeasi eroare -- lipseste "resources/js/Pages/Resources/Categories.vue"
- **Impact:** Nu pot gestiona categoriile de resurse (adaugare, editare, stergere categorii)

### [E3] Pagina de Categorii Sarcini -- EROARE
- **URL:** http://erp.local/tasks/categories
- **Ce am facut:** Am accesat pagina de categorii din modulul Sarcini
- **Ce s-a intamplat:** Aceeasi eroare -- lipseste "resources/js/Pages/Tasks/Categories.vue"
- **Impact:** Nu pot gestiona categoriile de sarcini

---

## III. CE LIPSESTE CONFORM SPECIFICATIILOR

### [L1] Categorii de resurse specifice muzicii clasice
Categoriile actuale sunt generice (IT, Mobilier, Materiale birou, Audio-Video, Vehicule). Conform specificatiilor, ar trebui sa existe:
- **Instrumente muzicale** (cel mai important!)
- **Sali de repetitie** (cu disponibilitate si rezervari)
- **Partituri si materiale muzicale**

Daca as vrea sa inregistrez un pian, nu am categorie dedicata "Instrumente muzicale". Trebuie sa-l pun la "Echipamente Audio-Video" care nu este corect.

### [L2] Tip de contributie "Donatie in natura"
Exista doar: Donatie (financiara), Sponsorizare (financiara), Voluntariat (non-financiara).
Lipseste un tip "Donatie in natura" pentru cazurile cand cineva doneaza un instrument, echipament etc. Am observat ca donatia de aparat foto Canon de la Novarion este marcata ca "Donatie financiara" dar nu are suma -- ceea ce nu e corect.

### [L3] Alocare resurse -- interfata complicata
Am incercat sa aloc pianul Steinway unui eveniment, dar sistemul cere campuri tehnice ("allocatable_type", "allocatable_id") care nu au sens pentru mine ca utilizator. Ar trebui sa fie un dropdown simplu: "Aloca pentru eveniment/serviciu/persoana".

### [L4] Modul de Rapoarte
Nu exista un modul dedicat de rapoarte. Conform necesitatilor unei asociatii conform OG 26/2000, ar trebui sa pot genera:
- Raport de sponsorizari pe perioada
- Raport de contributii pe sponsor
- Raport de inventar
- Raport de activitate pentru membrii echipei

### [L5] Gestionare evenimente separate
Nu exista un modul de Evenimente separat. Serviciile pot fi concerte/festivaluri, dar nu exista:
- Calendar de evenimente
- Planificare echipament pentru eveniment
- Buget pe eveniment
- Asociere sponsori cu eveniment

### [L6] Use-cases specifice muzica clasica lipsesc partial
Din requirements:
- "Sponsorizare concert/festival" -- partial (prin contracte)
- "Bursa pentru tineri muzicieni" -- lipseste complet
- "Donatie instrument muzical" -- partial (prin resurse, dar fara categorie dedicata)
- "Parteneriat educational" -- lipseste

---

## IV. PROBLEME DE UX SI IMBUNATATIRI

### [UX1] Mesajele de validare sunt in engleza
Cand trimit un formular gresit, mesajele apar in engleza: "The name field is required", "The email field must be a valid email address". Ar trebui sa fie in romana: "Campul nume este obligatoriu".

### [UX2] Campul "currency" obligatoriu la resurse
Cand creez o resursa (de ex. un pian), trebuie sa pun moneda obligatoriu, desi nu are sens pentru toate resursele. Un scaun sau un proiector nu au neaparat un pret in devize.

### [UX3] Numarul de contract ar trebui generat automat
Pe pagina de creare contract, numarul se genereaza (CTR-2026-0002) dar daca nu-l completez in formular, primesc eroare. Ar trebui sa se completeze automat.

### [UX4] ID-urile tipurilor de contributie au gap-uri
Tipurile de contributie sar de la ID 2 la ID 6 (Voluntariat). Probabil s-au sters tipuri intermediare. Nu afecteaza utilizarea dar e un semn de inconsistenta in baza de date.

### [UX5] Stergerea sponsorului sterge in cascada contractele si contributiile
Cand am sters sponsorul "Fundatia Mozart", contractul si contributia asociate au disparut complet. Ar fi mai bine sa se refuze stergerea daca exista contracte active, sau sa se ceara confirmare explicita cu lista a ce se va sterge.

### [UX6] Contributii in natura fara suma
Contributia #7 (aparat foto Canon de la Novarion) are amount=null dar este de tip "Donatie financiara". Ar trebui fie sa existe un tip "Donatie in natura" fie sa existe un camp separat pentru valoarea estimata a donatiei in natura.

---

## V. PRIORITATI DE REZOLVARE

### Prioritate CRITICA (blocheaza utilizarea)
1. **[E1]** Reparare pagina de Concedii (HR/Leaves) -- fisier Vue lipseste
2. **[E2]** Reparare pagina de Categorii Resurse -- fisier Vue lipseste
3. **[E3]** Reparare pagina de Categorii Sarcini -- fisier Vue lipseste

### Prioritate MARE (necesare pentru activitatea curenta)
4. **[L1]** Adaugare categorii de resurse specifice muzicii clasice (Instrumente muzicale, Sali de repetitie, Partituri)
5. **[L2]** Adaugare tip de contributie "Donatie in natura" (category: non_financial)
6. **[UX1]** Traducere mesaje de validare in romana
7. **[UX3]** Auto-completare numar contract in formular
8. **[UX5]** Protectie la stergere sponsor cu contracte/contributii active

### Prioritate MEDIE (imbunatatiri)
9. **[L3]** Simplificare interfata de alocare resurse (dropdown in loc de campuri tehnice)
10. **[UX2]** Campul currency sa nu fie obligatoriu la resurse
11. **[UX6]** Camp "valoare estimata" pentru donatii in natura

### Prioritate SCAZUTA (viitor)
12. **[L4]** Modul de Rapoarte
13. **[L5]** Modul de Evenimente / Calendar
14. **[L6]** Use-cases specifice (burse muzicieni, parteneriate educationale)

---

## VI. FLUXURI TESTATE DETALIAT

### Flux 1: Donatie completa -- Creare Sponsor cu Contract si Contributie
**Status: ACCEPTAT**

**Ce am facut:**
1. Am creat sponsorul "Fundatia Mozart pentru Arta Clasica" (tip: Sponsor Principal, email, telefon)
2. Am adaugat contactul "Ana Maria Popescu" (Director Executiv, email, telefon, primary)
3. Am actualizat sponsorul cu website si note
4. Am creat contractul "Contract Sponsorizare Concert de Craciun 2026" (15,000 EUR, 4 rate trimestriale)
5. Am inregistrat prima contributie de 3,750 EUR (transfer bancar, status: received)
6. Am verificat ca totul apare corect pe pagina de detalii sponsor

**Ce a functionat:**
- Toate operatiile CRUD (creare, citire, actualizare, stergere)
- Contactele se asociaza corect cu sponsorul
- Contributia se asociaza corect cu contractul
- Cautarea si filtrarea functioneaza
- Datele persistente si se afiseaza corect la revenire

### Flux 2: Catalog Servicii -- Definire si publicare serviciu
**Status: ACCEPTAT**

**Ce am facut:**
1. Am creat serviciul "Masterclass Pian - Maria Joao Pires" (tip: external, cost: 5,000 EUR, status: active)
2. Am verificat ca apare in lista de servicii cu numarul de abonamente
3. Am verificat pagina de vizualizare

**Ce a functionat:**
- Creare, listare, vizualizare, editare
- Asociere cu platforme prin abonamente

### Flux 3: Resource Management -- Inregistrare instrument
**Status: PARTIAL ACCEPTAT**

**Ce am facut:**
1. Am creat resursa "Pian Steinway Model D" (cod: PIAN-STW-D, serie: STW-D-2024-001, locatie: Sala Mare de Concert)
2. Am incercat sa aloc resursa unui eveniment

**Ce a functionat:**
- Creare, listare, cautare, filtrare
- Vizualizare cu detalii si alocari

**Probleme:**
- Nu exista categorie "Instrumente muzicale"
- Alocarea cere campuri tehnice (allocatable_type, allocatable_id)

### Flux 4: Team Management -- Adaugare membru si atribuire rol
**Status: ACCEPTAT**

**Ce am facut:**
1. Am creat angajata "Maria Constantinescu" (pozitie: Dirijor, full_time)
2. Am creat echipa "Orchestra" cu descriere
3. Am verificat ca angajatii si echipele se afiseaza corect

**Ce a functionat:**
- Creare angajat, creare echipa, asociere membrii cu echipe
- Vizualizare echipa cu membrii activi

---

## VII. INVENTAR PAGINI TESTATE

| Pagina | URL | Status |
|--------|-----|--------|
| Login | /login | OK |
| Dashboard | /dashboard | OK |
| Sponsori - Lista | /sponsors | OK |
| Sponsori - Creare | /sponsors/create | OK |
| Sponsori - Detalii | /sponsors/{id} | OK |
| Sponsori - Editare | /sponsors/{id}/edit | OK |
| Contracte - Lista | /contracts | OK |
| Contracte - Creare | /contracts/create | OK |
| Contracte - Detalii | /contracts/{id} | OK |
| Contracte - Editare | /contracts/{id}/edit | OK |
| Contributii - Lista | /contributions | OK |
| Contributii - Creare | /contributions/create | OK |
| Contributii - Detalii | /contributions/{id} | OK |
| Contributii - Editare | /contributions/{id}/edit | OK |
| Servicii - Lista | /services | OK |
| Servicii - Creare | /services/create | OK |
| Servicii - Detalii | /services/{id} | OK |
| Servicii - Editare | /services/{id}/edit | OK |
| Platforme - Lista | /platforms | OK |
| Platforme - Creare | /platforms/create | OK |
| Platforme - Detalii | /platforms/{id} | OK |
| Platforme - Editare | /platforms/{id}/edit | OK |
| Abonamente - Lista | /subscriptions | OK |
| Abonamente - Creare | /subscriptions/create | OK |
| Abonamente - Editare | /subscriptions/{id}/edit | OK |
| Resurse - Lista | /resources | OK |
| Resurse - Creare | /resources/create | OK |
| Resurse - Detalii | /resources/{id} | OK |
| Resurse - Editare | /resources/{id}/edit | OK |
| Resurse - Categorii | /resources/categories | **EROARE** |
| Angajati - Lista | /employees | OK |
| Angajati - Creare | /employees/create | OK |
| Angajati - Detalii | /employees/{id} | OK |
| Angajati - Editare | /employees/{id}/edit | OK |
| Echipe - Lista | /teams | OK |
| Echipe - Creare | /teams/create | OK |
| Echipe - Detalii | /teams/{id} | OK |
| Echipe - Editare | /teams/{id}/edit | OK |
| Concedii | /hr/leaves | **EROARE** |
| Sarcini - Lista | /tasks | OK |
| Sarcini - Creare | /tasks/create | OK |
| Sarcini - Detalii | /tasks/{id} | OK |
| Sarcini - Editare | /tasks/{id}/edit | OK |
| Sarcini - Kanban | /tasks/kanban | OK |
| Sarcini - Categorii | /tasks/categories | **EROARE** |
| Profil | /profile | OK |
| Utilizatori - Lista | /users | OK |
| Utilizatori - Creare | /users/create | OK |

**Total: 44 pagini testate, 41 OK, 3 cu EROARE**

---

*Raport intocmit de Dl. Ionescu, presedintele Asociatiei de Muzica Clasica*
*Data: 19 februarie 2026*
