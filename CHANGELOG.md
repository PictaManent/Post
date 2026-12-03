# Changelog

Registro delle versioni del tema PostSrl: la più recente è in cima.

## Versioni

Il progetto usa il [Semantic Versioning](https://semver.org/lang/it/): `MAJOR.MINOR.PATCH`.

- **PATCH** (`0.1.0` → `0.1.1`): correzioni e modifiche solo di layout, grafica o CSS, compresi i materiali del design (font, logo, immagini, favicon).
- **MINOR** (`0.1.1` → `0.2.0`): solo per nuove funzionalità (nuove pagine, template, sezioni, funzioni).
- **MAJOR** (`0.x` → `1.0.0`): la `1.0.0` è la messa online definitiva del sito; dopo, solo per cambiamenti che rompono la compatibilità.

Finché la versione è `0.x` il tema è in sviluppo.

## Come aggiungere una voce

Prima di committare aggiungi una voce **in cima**, subito sotto la riga `---`, oppure estendi l'ultima se non è ancora stata committata. Quando cambi versione, aggiorna lo stesso numero anche in `wp-content/themes/postsrl/style.css` (`Version:`).

```
## [0.2.0] · AAAA-MM-GG · Nome Cognome · branch

- cosa è cambiato (e perché, se non è ovvio)
```

---

## [0.2.1] · 2026-12-02 · Federico Petrucci · main

- Favicon dalla "P." del logo (P bianca e punto blu su fondo blu notte): `favicon.ico`, icone PNG e icona per iOS in `assets/img/favicon/`; anche `/favicon.ico` rimanda lì finché in WordPress non viene impostata un'Icona del sito

## [0.2.0] · 2026-12-02 · Federico Petrucci · main

- Pagine legali con il template "Testo legale" (header, footer e stili del design): Privacy policy con i link alle 4 informative PDF (`assets/docs/`) e Cookie policy; testo modificabile nell'editor, con quello del design come riserva nel tema; collegate dal footer e dal consenso del form
- Form contatti gestito da WordPress invece di FormSubmit: endpoint `postsrl/v1/contatti`, ogni richiesta salvata in bacheca ("Richieste") e inviata via email a marketing@redabissi.com (Reply-To del cliente), con anti-spam e limite di invii
- In locale Mailpit (http://localhost:9042) raccoglie le email inviate da WordPress

## [0.1.0] · 2026-12-02 · Federico Petrucci · main

- Ambiente locale Docker (WordPress 7.1 su PHP 8.3, MySQL, phpMyAdmin, WP-CLI) con il tema montato dalla repo
- Tema PostSrl: header, footer, stili, script e logo dal design (`index.html` della cartella figma del cliente)
- Home: template di pagina "Home" con una sezione per file (hero, chi siamo, cosa facciamo, AI Metrik, metodo, principi, contatti); form contatti via FormSubmit come nel design
- Prima pubblicazione su Register.it (postsrl.com)
