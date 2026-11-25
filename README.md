# MOWD — vitrine web

La vitrine est une application PHP sans dépendance de build.

## Structure

- `index.php` compose la page d'accueil.
- `partials/` contient l'en-tête, la navigation, le pied de page, le formulaire et les sections réutilisables.
- `css/mowd.css` contient le design system exclusif à MOWD.
- `js/mowd.js` contient les interactions en JavaScript moderne, sans jQuery.
- `indeform/` et `indeform/formpilot/` sont des landing pages indépendantes, avec leurs propres feuilles de styles.

Bootstrap 5.3.9 est chargé depuis son CDN officiel. Bootstrap 6 étant encore en alpha, la branche 5.3 est le socle stable retenu.

## Prévisualisation locale

```powershell
php -S 127.0.0.1:8080
```

Puis ouvrir `http://127.0.0.1:8080/`.

## Formulaire

Le formulaire conserve reCAPTCHA, ajoute un jeton CSRF, un champ anti-robot discret et applique le modèle Post/Redirect/Get. Pour retirer définitivement le secret des sources après déploiement, renseigner `MOWD_RECAPTCHA_SECRET` dans l'environnement de l'hébergement.

## Publication

Cette refonte est uniquement locale. Vérifier les trois URLs, le formulaire sur une préproduction et les liens externes avant de publier.
