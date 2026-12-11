# 📝 Gestor de tasques · Mini MVC en PHP

Aplicació web de gestió de tasques (CRUD) feta amb **PHP natiu** seguint el patró arquitectònic **Model-Vista-Controlador (MVC)**, amb un router propi, connexió a MySQL amb PDO (patró Singleton), validació de formularis i missatges flash.

> Projecte del mòdul **M613 · B2 (POO) · TASCA-02** · CFGS DAW.

---

## ✨ Funcionalitats

- **CRUD complet de tasques**: crear, llistar (amb el total), editar i eliminar (amb confirmació JavaScript).
- **Router personalitzat** amb rutes fixes i dinàmiques (`/tasques/{id}`). Les rutes fixes es comproven abans que les dinàmiques.
- **`basePath` automàtic**: el router calcula la carpeta d'instal·lació a partir de `$_SERVER['SCRIPT_NAME']`, així que l'app funciona a qualsevol carpeta de `localhost` sense tocar el codi.
- **Pàgina 404** per a rutes inexistents i per a identificadors de tasca que no existeixen o no són vàlids.
- **Base de dades** amb PDO, sentències preparades i gestió d'errors amb `try/catch`.
- **Singleton** per a la connexió (constructor privat i `getInstance()`).
- **`FlashMessages`**: notificacions guardades a la sessió i mostrades un sol cop (`success`, `error`, `warning`, `info`), amb alertes de Bootstrap.
- **`Validator`**: validació del nom i de l'`id` de la ruta. Si falla, es torna al formulari amb el missatge d'error i el valor escrit.
- **Interfície** amb Bootstrap 5 i Bootstrap Icons: responsive, breadcrumbs, animacions CSS suaus, empty state i footer fix a la part inferior.

---

## 🧰 Requisits

| Component | Versió |
|---|---|
| PHP | **8.1 o superior** (amb les extensions `pdo_mysql` i `mbstring`) |
| MySQL / MariaDB | 5.7+ / 10.3+ |
| Apache | amb `mod_rewrite` activat i `AllowOverride All` |

Funciona directament amb **XAMPP**, **WAMP** o **MAMP**.

---

## 🚀 Instal·lació

1. **Clona el repositori** dins la carpeta pública del servidor (a XAMPP, `htdocs`):

   ```bash
   git clone <URL-DEL-TEU-REPOSITORI> htdocs/02-PHP-MVC
   ```

2. **Crea la base de dades.** Importa `mini_mvc.sql` des de phpMyAdmin, o per terminal:

   ```bash
   mysql -u root -p < mini_mvc.sql
   ```

   El script crea la base de dades `mini_mvc`, la taula `tasques` i hi insereix unes dades d'exemple.

3. **Revisa la connexió** a `config/Database.php`. Per defecte està pensada per a XAMPP:

   ```php
   private const HOST = 'localhost';
   private const DB   = 'mini_mvc';
   private const USER = 'root';
   private const PASS = '';
   ```

4. **Obre l'aplicació** al navegador:

   ```
   http://localhost/02-PHP-MVC/
   ```

> No cal configurar res més: si canvies el nom de la carpeta, el `basePath` s'ajusta sol.

---

## 🗂️ Estructura del projecte

```
/
├── config/
│   └── Database.php          # Connexió PDO (Singleton)
├── controllers/
│   ├── HomeController.php    # Pàgina d'inici i 404
│   └── TaskController.php    # Lògica del CRUD de tasques
├── models/
│   └── Tasca.php             # Accés a dades (getAll, find, create, update, delete)
├── views/
│   ├── layouts/              # header.php i footer.php
│   ├── home/                 # index.php i 404.php
│   └── tasques/              # index.php, create.php i edit.php
├── helpers/
│   ├── FlashMessages.php     # Missatges flash a la sessió
│   └── Validator.php         # Validació de dades i paràmetres de ruta
├── assets/
│   └── css/style.css         # Estils i animacions
├── .htaccess                 # Reescriptura d'URLs cap a index.php
├── Router.php                # Router personalitzat
├── index.php                 # Front controller (punt d'entrada)
└── mini_mvc.sql              # Script de creació de la base de dades
```

---

## 🧭 Rutes

| Mètode | Ruta | Acció |
|---|---|---|
| GET | `/` | Pàgina principal |
| GET | `/tasques` | Llistat de tasques |
| GET | `/tasques/create` | Formulari de creació |
| POST | `/tasques` | Processar creació |
| GET | `/tasques/{id}/edit` | Formulari d'edició |
| POST | `/tasques/{id}` | Processar actualització |
| POST | `/tasques/{id}/delete` | Eliminar tasca |

Qualsevol altra ruta, o un `{id}` que no sigui un enter positiu o no existeixi a la base de dades, mostra la pàgina **404**.

---

## 🏗️ Com funciona

1. Totes les peticions arriben a `index.php` gràcies al `.htaccess`.
2. El **Router** calcula el `basePath`, treu aquest prefix de la URL i busca la ruta que coincideix (primer les fixes, després les dinàmiques).
3. El **Controlador** valida les dades amb el `Validator`, demana o desa les dades al **Model** i tria la **Vista**.
4. El **Model** (`Tasca`) només llegeix i escriu dades amb sentències preparades; no genera HTML.
5. Les **Vistes** només presenten les dades i fan servir `BASE_PATH` per construir les URLs.

### Validació

| Camp | Regla |
|---|---|
| `nom` | Obligatori (després de `trim()`) i màxim 255 caràcters |
| `id` | Enter positiu; si no ho és, o la tasca no existeix, es mostra el 404 |

---

## 🎥 Demostració

Vídeo demostratiu (CRUD, error de validació i pàgina 404): `https://drive.google.com/file/d/1bV_Y__VPGg-pf_Codi01IIosQkT3rlym/view?usp=sharing`

---

## 👤 Autor

Óscar Benítez Uroz · M613 DAW · Curs 2026-2027
