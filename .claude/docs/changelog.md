# Changelog

## 2026-02-20 - Fix 4 probleme minore raportate de agentul client

### [P1] Slug generat automat la categorii
- Eliminat campul "slug" din formularele Vue (Resources/Categories.vue, Tasks/Categories.vue)
- Slug-ul se genereaza automat pe backend cu Str::slug() in ResourceController si TaskController
- Gestionare coliziuni slug: daca slug-ul exista deja, se adauga sufix numeric (-1, -2, etc.)
- Eliminata validarea "slug required" din controllere

### [P2] Contract CTR-2026-0002 cu sponsor inexistent
- Sponsorul "Fundatia Mozart" (ID 6) era soft-deleted dar contractul CTR-2026-0002 inca il referentia
- Restaurat sponsorul cu status "inactive" prin migratie
- Schimbat FK constraint pe contracts.sponsor_id de la ON DELETE CASCADE la ON DELETE SET NULL
- Previne pe viitor: stergerea unui sponsor seteaza sponsor_id la NULL in loc sa stearga contractul

### [P3] Ruta /hr/employees returna 404
- Adaugat redirect de la /hr/employees catre employees.index in routes/web.php

### [P4] Contributii financiare fara suma
- Adaugat validare backend: contributiile de tip financiar (category='financial') necesita suma obligatorie (min 0.01)
- Validarea se aplica atat la store cat si la update in ContributionController
- Adaugat indicatie vizuala pe frontend (label "Suma *" si mesaj de avertizare) in Create.vue si Edit.vue

### Teste
- Actualizat ResourceCategoriesTest: eliminat slug din request-uri, adaugat teste auto-generare slug si coliziuni
- Actualizat TaskCategoriesTest: eliminat slug din request-uri, adaugat teste auto-generare slug si coliziuni
- Actualizat ContributionControllerTest: adaugat 4 teste noi pentru validare suma financiara
- Creat HrEmployeesRedirectTest: 2 teste pentru redirect /hr/employees
- Total: 257 teste, 1148 asertiuni, 0 esecuri

## 2026-02-19 - Fix probleme raportate de client (Dl. Ionescu)

### Pagini Vue noi (CRITICE)
- [E1] Creat `HR/Leaves/Index.vue` - pagina lista concedii cu aprobare/respingere si creare prin modal
- [E2] Creat `Resources/Categories.vue` - pagina CRUD categorii resurse cu modal
- [E3] Creat `Tasks/Categories.vue` - pagina CRUD categorii sarcini cu color picker

### CRUD backend pentru categorii
- Adaugat metode storeCategory/updateCategory/destroyCategory in ResourceController
- Adaugat metode storeCategory/updateCategory/destroyCategory in TaskController
- Adaugat 6 rute noi in web.php pentru CRUD categorii (resurse + sarcini)

### Date noi (migratie)
- [L1] Adaugat 3 categorii resurse muzica clasica: Instrumente muzicale, Sali de repetitie, Partituri si materiale muzicale
- [L2] Adaugat tip contributie "Donatie in natura" (non_financial)

### UX
- [UX1] Creat fisier traduceri validare romana: lang/ro/validation.php
- [UX3] Camp numar contract readonly cu hint "Generat automat"
- [UX5] Protectie stergere sponsor cu contracte/contributii active - mesaj eroare clar

### Teste
- 28 teste noi in 4 fisiere (LeavesPageTest, ResourceCategoriesTest, TaskCategoriesTest, SponsorDeleteProtectionTest)
- Total: 247 teste, 1125 asertiuni, 0 esecuri

### Fisiere auxiliare
- Creat EmployeeFactory pentru teste