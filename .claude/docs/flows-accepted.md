# FLUXURI ACCEPTATE - ERP Asociație Muzică Clasică

**Ultima actualizare:** 2026-02-20  
**Validat de:** Dl. Ionescu, Președinte Asociație

---

## Sistem de categorii (Resurse și Sarcini)

### Status: ✅ ACCEPTAT

### Flux validat:
1. Utilizatorul accesează pagina Categorii (Resurse sau Sarcini)
2. Apasă butonul "Adaugă Categorie"
3. Completează formular:
   - **Nume** (obligatoriu)
   - **Descriere** (opțional)
   - **Categorie părinte** (doar pentru Resurse, opțional)
   - **Culoare** (doar pentru Sarcini, opțional)
   - **Activ** (checkbox, implicit bifat)
4. NU există câmp "slug" în formular
5. La salvare, slug-ul se generează automat din numele categoriei
6. Dacă există duplicate, se adaugă suffix numeric (-1, -2, etc.)
7. În tabel, utilizatorul vede slug-ul generat automat

### Verificări tehnice:
- Frontend: Câmp slug eliminat din formulare Vue
- Backend: Generare automată în `ResourceController::storeCategory()` și `TaskController::storeCategory()`
- Unicitate: Verificare automată cu suffix numeric

---

## Contracte cu sponsori

### Status: ✅ ACCEPTAT

### Flux validat:
1. Contract CTR-2026-0002 afișează corect sponsorul "Fundația Mozart"
2. Relația `sponsor_id` funcționează corect
3. În lista de contracte, numele sponsorului apare în loc de "N/A"

### Verificări tehnice:
- Model Contract: relație `belongsTo(Sponsor::class)` funcțională
- Eager loading: `with('sponsor')` în query-uri
- Migrare: foreign key `sponsor_id` corect definită

---

## Redirecționare /hr/employees → /employees

### Status: ✅ ACCEPTAT

### Flux validat:
1. Utilizator accesează `/hr/employees` (vechea rută)
2. Este redirecționat automat către `/employees`
3. Pagina se încarcă fără eroare 404

### Verificări tehnice:
- Rută: `Route::get('hr/employees', fn () => redirect()->route('employees.index'))`
- Nume rută: `hr.employees.redirect`
- Backward compatibility menținută

---

## Validare contribuții financiare

### Status: ✅ ACCEPTAT

### Flux validat:

**Contribuție financiară (Donație/Sponsorizare):**
1. Utilizator selectează tip contribuție: Donație sau Sponsorizare
2. Câmpul "Sumă" devine obligatoriu
3. Dacă încearcă să salveze fără sumă → primește eroare de validare
4. Dacă încearcă să salveze cu sumă 0 → primește eroare de validare
5. Doar sume > 0.01 sunt acceptate

**Contribuție non-financiară (Voluntariat/Donație în natură):**
1. Utilizator selectează tip contribuție: Voluntariat sau Donație în natură
2. Câmpul "Sumă" este opțional (poate fi gol)
3. Se poate salva fără sumă

### Verificări tehnice:
- Validare dinamică în `ContributionController::store()` și `update()`
- Regula: `required|numeric|min:0.01` pentru categoria `financial`
- Regula: `nullable|numeric|min:0` pentru categoria `non_financial`
- Tipuri contribuții cu categorii corecte în baza de date

---

## FLUX URMĂTOR DE TESTAT

### 1. Gestionare Sponsori - Flux donație completă
- [ ] Creare sponsor nou
- [ ] Generare contract de sponsorizare
- [ ] Înregistrare contribuție financiară
- [ ] Verificare status plată
- [ ] Afișare istoric complet sponsor

### 2. Catalog Servicii - Definire și publicare serviciu
- [ ] Creare serviciu nou (ex: Masterclass pian)
- [ ] Asociere cu platformă/inițiativă
- [ ] Listare și filtrare în catalog
- [ ] Publicare/arhivare serviciu

### 3. Resource Management - Înregistrare instrument și alocare
- [ ] Adăugare instrument muzical în inventar
- [ ] Atribuire locație și responsabil
- [ ] Alocare pentru eveniment
- [ ] Înregistrare returnare

### 4. Team Management - Adăugare membru și atribuire rol
- [ ] Creare membru nou
- [ ] Atribuire rol și responsabilități
- [ ] Urmărire participare la evenimente
- [ ] Evaluare performanță

---

**Notă:** Fluxurile marcate cu ✅ sunt complet validate end-to-end și pot fi considerate în producție.
