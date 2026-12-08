# Services — Électricité, MDF et aménagement de salon

Site de réservation pour l'entreprise de Simo (électricien + menuisier MDF).
Le client choisit un service, une date, un créneau et une ville, laisse son nom
et son téléphone — l'admin confirme par téléphone / WhatsApp.
**Aucun paiement en ligne** : le paiement se fait à la livraison, après les travaux.
(Acompte 50 % seulement pour le MDF, car il est découpé sur mesure.)

Base : Bagisto 2.4.x (Laravel 12) standard, installé avec `composer create-project`,
avec ses données démo. Le cœur de Bagisto n'est pas touché : tout le code
personnalisé est dans `packages/Simo/Services`.

## Les 5 morceaux (مقاطع) — chacun s'installe et se change seul

### 1. Base Bagisto

```bash
composer create-project bagisto/bagisto services-store
cd services-store
php artisan bagisto:install --no-interaction --demo-samples
```

Pendant l'installation : base de données, nom du site, e-mail admin.
Vérifier : `php artisan serve` puis ouvrir http://localhost:8000 → page d'accueil 200.

### 2. Le package Services

Le package est déjà dans `packages/Simo/Services`. Pour l'activer sur une
nouvelle copie du projet :

1. Dans `composer.json`, ajouter dans `autoload.psr-4` :
   ```json
   "Simo\\Services\\": "packages/Simo/Services/src"
   ```
2. Dans `bootstrap/providers.php`, ajouter :
   ```php
   use Simo\Services\Providers\ServicesServiceProvider;
   // ... et dans le tableau des providers :
   ServicesServiceProvider::class,
   ```
3. Puis :
   ```bash
   composer dump-autoload
   php artisan optimize:clear
   ```

### 3. Thème / design

Le design utilise le thème Bagisto par défaut (Tailwind). Les vues du package
sont dans `packages/Simo/Services/src/Resources/views/shop/`.
Pour changer les couleurs ou la mise en page, on touche seulement ces vues —
jamais le cœur de Bagisto.

### 4. Contenu + prix (seed)

Les services, les prix et les villes sont dans le package :

- `packages/Simo/Services/src/Database/Seeders/ServicesSeeder.php` — 22 services (10 électricité, 9 MDF, 3 packs salon), prix « à partir de », en FR/AR/EN.
- `packages/Simo/Services/src/Database/Seeders/data/cities.php` — 11 villes, frais de déplacement, délais, quartiers.
- `packages/Simo/Services/src/Database/Seeders/LocalesSeeder.php` — active les langues AR + EN.

Pour installer les tables et le contenu (après le morceau 2) :

```bash
php artisan simo:services-install
```

Cette commande fait `migrate` + seed. Pour refaire seulement le contenu :

```bash
php artisan db:seed --class="Simo\Services\Database\Seeders\ServicesDatabaseSeeder" --force
```

Pour changer un prix ou un texte : modifier le seeder, puis relancer la commande
ci-dessus. Ou modifier directement dans l'admin : **Services → Catalogue des services**.

### 5. Déploiement sur Hostinger (hébergement mutualisé)

1. Sur le serveur, dans le dossier du domaine : `composer create-project bagisto/bagisto .`
   (ou copier le projet local, **sans** le dossier `vendor/` — le refaire sur place).
2. Copier le dossier `packages/Simo/Services` du projet local vers le serveur.
3. Faire les étapes du morceau 2 (composer.json + providers.php + `composer dump-autoload`).
4. Créer la base de données dans hPanel, mettre les accès dans `.env`
   (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).
5. Lancer :
   ```bash
   php artisan bagisto:install --no-interaction --demo-samples
   php artisan simo:services-install
   php artisan optimize:clear
   ```
6. Dans l'admin (**Configuration → Services business**) : remplir le nom de
   l'entreprise, le numéro WhatsApp, le téléphone et l'adresse.
7. Vérifier : page d'accueil, `/services`, une page de réservation, l'admin.

## Ce qu'il reste à remplir (Simo)

Dans l'admin, **Configuration → Services business** :

- **Nom de l'entreprise** — pour le moment `[Nom de l'entreprise]`.
- **Numéro WhatsApp** — avec l'indicatif, ex. `2126XXXXXXXX` (sans `+`).
  Tant qu'il est vide, le bouton WhatsApp ne s'affiche pas.
- **Téléphone** et **adresse** — vides pour le moment.

Plus tard (après l'hébergement + le domaine) : Meta — le champ **ID du Pixel
Meta** et le **code de vérification du domaine** sont dans
**Configuration → Services business → Meta (Facebook)**. Vides pour le moment :
le Pixel ne se charge pas tant qu'ils sont vides. La liaison du compte Facebook
dans Accounts Center reste à faire par Simo.

## Les pages

- `/services` — catalogue, 3 catégories, 3 packs salon
- `/services/electricite`, `/services/menuiserie-mdf`, `/services/amenagement-salon`
- `/services/{slug}` — détail d'un service (prix, FAQ, bouton réserver)
- `/reservation` — formulaire (service, date, créneau, ville, nom, téléphone)
- `/villes/{slug}` — page par ville (11 villes, FR + AR)
- `/guides/prix-electricien-maroc`, `/guides/prix-placard-dressing-maroc`,
  `/guides/prix-salon-marocain-maroc`, `/guides/comment-lire-un-devis`
- `/comment-ca-marche`, `/realisations`, `/avis`, `/zones-intervention`
- `/sitemap-services.xml` — sitemap avec hreflang FR/AR/EN

Admin : **Services → Réservations** (nouvelle / confirmée / terminée / annulée)
et **Services → Catalogue des services** (prix, textes, actif / inactif).

## Langues

FR / AR / EN. L'arabe est la source principale. Les textes du package sont dans
`packages/Simo/Services/src/Resources/lang/{ar,fr,en}/app.php`
(les 19 autres langues ont le texte anglais en secours, comme dans Bagisto).
Vérifier : `php artisan bagisto:translations:check`.

## Commandes utiles

```bash
php artisan simo:services-install   # migrate + seed du package + publication des images
php artisan simo:services-test-data # MAD + arabe par défaut + logo + catégories/produits de test + désactivation du catalogue démo
php artisan bagisto:translations:check
vendor/bin/pint --dirty             # style du code modifié
php artisan optimize:clear          # après chaque changement de config/code
```

La page d'accueil `/` redirige vers `/services` (règle dans le `.htaccess` à la
racine du projet, à déployer avec le reste). Les images du package sont publiées
dans `public/vendor/simo-services/images` par `simo:services-install`.

Pour le serveur de test local, `php artisan serve` marche. Si on utilise
`php -S` directement, il faut le fichier `router.php` (à la racine du projet)
sinon les URLs avec une extension comme `/sitemap-services.xml` renvoient 404 :

```bash
php -S 127.0.0.1:8000 -t public router.php
```

---

<p align="center">
  <a href="http://www.bagisto.com">
    <picture>
      <source media="(prefers-color-scheme: dark)" srcset="https://raw.githubusercontent.com/bagisto/temp-media/0b0984778fae92633f57e625c5494ead1fe320c3/dark-logo-P5H7MBtx.svg">
      <source media="(prefers-color-scheme: light)" srcset="https://bagisto.com/wp-content/themes/bagisto/images/logo.png">
      <img src="https://bagisto.com/wp-content/themes/bagisto/images/logo.png" alt="Bagisto logo">
    </picture>
  </a>
</p>

<p align="center">
    <a href="https://packagist.org/packages/bagisto/bagisto"><img src="https://poser.pugx.org/bagisto/bagisto/d/total.svg" alt="Total Downloads"></a>
    <a href="https://packagist.org/packages/bagisto/bagisto"><img src="https://poser.pugx.org/bagisto/bagisto/v/stable.svg" alt="Latest Stable Version"></a>
    <a href="https://packagist.org/packages/bagisto/bagisto"><img src="https://poser.pugx.org/bagisto/bagisto/license.svg" alt="License"></a>
    <a href="#backers"><img src="https://opencollective.com/bagisto/backers/badge.svg" alt="Backers on Open Collective"></a>
    <a href="#sponsors"><img src="https://opencollective.com/bagisto/sponsors/badge.svg" alt="Sponsors on Open Collective"></a>
    <a href="https://www.codetriage.com/bagisto/bagisto"><img src="https://www.codetriage.com/bagisto/bagisto/badges/users.svg" alt="Open Source Helpers"></a>
</p>

<p align="center">
    <a href="https://twitter.com/intent/follow?screen_name=bagistoshop"><img src="https://img.shields.io/twitter/follow/bagistoshop?style=social"></a>
    <a href="https://www.youtube.com/channel/UCbrfqnhyiDv-bb9QuZtonYQ"><img src="https://img.shields.io/youtube/channel/subscribers/UCbrfqnhyiDv-bb9QuZtonYQ?style=social"></a>
</p>

<p align="center">
    ➡️ <a href="https://bagisto.com/en/">Website</a> | <a href="https://devdocs.bagisto.com/">Documentation</a> | <a href="https://devdocs.bagisto.com/getting-started/installation.html">Installation Guide</a> | <a href="https://devdocs.bagisto.com/getting-started/installation.html#%F0%9F%90%B3-docker-installation">Docker Installation</a>  | <a href="https://forums.bagisto.com/">Forums</a> | <a href="https://www.facebook.com/groups/bagisto/">Community</a> ⬅️
</p>

<p align="center">
    <img src="https://flagicons.lipis.dev/flags/4x3/sa.svg" alt="Arabic" width="24" style="display:block; margin:6px auto;">
    <img src="https://flagicons.lipis.dev/flags/4x3/de.svg" alt="German" width="24" style="display:block; margin:6px auto;">
    <img src="https://flagicons.lipis.dev/flags/4x3/us.svg" alt="English" width="24" style="display:block; margin:6px auto;">
    <img src="https://flagicons.lipis.dev/flags/4x3/es.svg" alt="Spanish" width="24" style="display:block; margin:6px auto;">
    <img src="https://flagicons.lipis.dev/flags/4x3/fr.svg" alt="French" width="24" style="display:block; margin:6px auto;">
    <img src="https://flagicons.lipis.dev/flags/4x3/il.svg" alt="Hebrew" width="24" style="display:block; margin:6px auto;">
    <img src="https://flagicons.lipis.dev/flags/4x3/in.svg" alt="Hindi" width="24" style="display:block; margin:6px auto;">
    <img src="https://flagicons.lipis.dev/flags/4x3/it.svg" alt="Italian" width="24" style="display:block; margin:6px auto;">
    <img src="https://flagicons.lipis.dev/flags/4x3/jp.svg" alt="Japanese" width="24" style="display:block; margin:6px auto;">
    <img src="https://flagicons.lipis.dev/flags/4x3/nl.svg" alt="Dutch" width="24" style="display:block; margin:6px auto;">
    <img src="https://flagicons.lipis.dev/flags/4x3/be.svg" alt="Belgian" width="24" style="display:block; margin:6px auto;">
    <img src="https://flagicons.lipis.dev/flags/4x3/ch.svg" alt="Swiss" width="24" style="display:block; margin:6px auto;">
    <img src="https://flagicons.lipis.dev/flags/4x3/at.svg" alt="Austrian" width="24" style="display:block; margin:6px auto;">
    <img src="https://flagicons.lipis.dev/flags/4x3/se.svg" alt="Swedish" width="24" style="display:block; margin:6px auto;">
    <img src="https://flagicons.lipis.dev/flags/4x3/no.svg" alt="Norwegian" width="24" style="display:block; margin:6px auto;">
    <img src="https://flagicons.lipis.dev/flags/4x3/dk.svg" alt="Danish" width="24" style="display:block; margin:6px auto;">
    <img src="https://flagicons.lipis.dev/flags/4x3/fi.svg" alt="Finnish" width="24" style="display:block; margin:6px auto;">
    <img src="https://flagicons.lipis.dev/flags/4x3/ie.svg" alt="Irish" width="24" style="display:block; margin:6px auto;">
    <img src="https://flagicons.lipis.dev/flags/4x3/br.svg" alt="Portuguese (Brazil)" width="24" style="display:block; margin:6px auto;">
    <img src="https://flagicons.lipis.dev/flags/4x3/tr.svg" alt="Turkish" width="24" style="display:block; margin:6px auto;">
    <img src="https://flagicons.lipis.dev/flags/4x3/cn.svg" alt="Chinese (Simplified)" width="24" style="display:block; margin:6px auto;">
</p>

<a href="https://www.youtube.com/watch?v=OHbte7hdxYU">
    <img class="flag-img" src="https://raw.githubusercontent.com/bagisto/temp-media/master/bagisto-featured.png" alt="Bagisto Featured Video" width="100%">
</a>

# Introduction

**Bagisto is an open-source [Laravel eCommerce](https://www.bagisto.com/) and [multi-vendor marketplace](https://bagisto.com/en/laravel-multi-vendor-marketplace/) platform for building scalable online commerce solutions.** Built with [Laravel](https://laravel.com/) and [Vue.js](https://vuejs.org/), Bagisto provides a flexible and customizable foundation for businesses to launch online stores, multi-vendor marketplaces, and enterprise commerce experiences.

Whether you're building a single-vendor store, [B2B eCommerce](https://bagisto.com/en/b2b-ecommerce/) platform, or multi-vendor marketplace, Bagisto helps reduce development time and cost while giving you the freedom to customize and scale your commerce solution.

![Repo Stats](https://raw.githubusercontent.com/bagisto/temp-media/master/stats.webp)

# Getting Started

![Getting Started](https://raw.githubusercontent.com/bagisto/temp-media/master/geting-starded.png)

[Install Bagisto](https://devdocs.bagisto.com/getting-started/installation.html) with or without Composer (Check [Requirement Details](https://bagisto.com/en/download/))

Follow the [Getting Started with Bagisto](https://www.youtube.com/watch?v=s_DhQrjK8Tw&list=PLe30vg_FG4OS3BU8rHUKQZ2mnX45xwSMc) Tutorial

You can browse through the Free [Live Demo](https://demo.bagisto.com/)

## ☁️ Bagisto Cloud Hosting

Deploy and scale your Bagisto store effortlessly with [Bagisto Cloud Hosting](https://bagisto.com/en/cloud-hosting/)  a fully managed, optimized hosting solution built specifically for Bagisto. Enjoy automatic scaling, built-in security, one-click updates, and expert support so you can focus on growing your business.

[**Deploy Bagisto on Cloud Hosting**](https://bagisto.com/en/cloud-hosting/)

<a href="https://bagisto.com/en/cloud-hosting/">
    <img src="https://github.com/bagisto/temp-media/blob/master/bagisto_cloud.webp" alt="Deploy Bagisto on Cloud Hosting">
</a>

## ☁️ Cloud Installation via Amazon AMI

You can also deploy Bagisto quickly using our pre-configured Amazon Machine Image (AMI) available on the AWS Marketplace:

👉 [**Launch Bagisto on AWS**](https://aws.amazon.com/marketplace/pp/prodview-r3xv62axcqkpa)

This AMI allows you to get started with Bagisto on a cloud environment without manual setup. Ideal for scalable production or testing environments.

# Accelerate Your Online Store Launch with the Bagisto Starter Pack!

Empower your e-commerce journey with the [Bagisto Starter Pack](https://store.webkul.com/bagisto-starter-pack.html), streamlining setup and integration for a seamless online store launch. Get ready to unlock success in the digital marketplace!

# Open Source B2B eCommerce Platform

The [B2B eCommerce Platform](https://bagisto.com/en/b2b-commerce-platform/) enhances your Bagisto store with advanced Business-to-Business (B2B) features. It enables company-based purchasing, multi-user access, quote negotiation, and procurement management — empowering businesses to handle B2B workflows efficiently within a single platform.

![Bagisto B2B Ecommerce Image](https://github.com/bagisto/temp-media/blob/master/intro-banner.webp)

# Multi Vendor Marketplace

[Multi Vendor Marketplace](https://bagisto.com/en/laravel-multi-vendor-marketplace/) transforms a standard store into a complete marketplace, allowing the admin to manage sellers, commissions, product approvals, and order handling, while giving vendors a dedicated dashboard to manage their catalog, orders, and transactions.

![Multi Vendor Marketplace Image](https://github.com/bagisto/temp-media/blob/master/multi-vendor-marketplace.webp)

# Multi Tenant eCommerce

[Multi Tenant eCommerce](https://bagisto.com/en/laravel-multi-tenant-saas/) in Bagisto allows businesses to build a SaaS-based marketplace platform where multiple vendors or merchants can create and manage their own individual stores under a single system.

![Multi Tenant eCommerce Image](https://github.com/bagisto/temp-media/blob/master/multi-tenant.webp)

# POS

[Point of Sale](https://bagisto.com/en/laravel-pos/) system manages retail operations efficiently, handling inventory management and fast customer checkout for your store.

![POS Image](https://github.com/bagisto/temp-media/blob/master/pos.webp)

# Headless Commerce

The power of headless laravel commerce now comes to Bagisto enabling you to experience seamless and easily scalable storefront performance. Backed by some of the hottest tech stacks, Bagisto commerce can now be used to build powerful headless commerce solutions offering blazing-fast speed and easy customization powered by Next.js

## Next.js Commerce

![Next.js Logo](https://raw.githubusercontent.com/bagisto/temp-media/master/next.png)

Develop and deploy your next headless commerce storefronts with Next JS and Bagisto: [https://github.com/bagisto/nextjs-commerce](https://github.com/bagisto/nextjs-commerce)

# Open Source Mobile eCommerce

Revolutionize Your Online Store with Bagisto's Open Source eCommerce Mobile

![Mobile View Example Screens](https://raw.githubusercontent.com/bagisto/temp-media/master/open-source-ecommerce-mobile.png)

Mobile eCommerce powered by Flutter & Laravel: https://github.com/bagisto/opensource-ecommerce-mobile-app

# AI Powered eCommerce

You can integrate popular large language models like GPT-5, Gemini 3, Mistral, and LLaMA 4, Grok (xAI),GLM 4.6,Kimi-K2, Qwen 3, Deepseek etc to build [AI-powered eCommerce](https://bagisto.com/en/extensions/laravel-chatbot-using-openai-chatgpt-llm/) applications with Bagisto. Some of the popular use cases where you can make use of LLMs to build AI apps are chatbot, automated product descriptions, customer support, search, and recommendations.

![AI Powered eCommerce Examples](https://raw.githubusercontent.com/bagisto/temp-media/master/ai_powered_ecommerce.png)

You can incorporate LLM API with your bagisto applications to send and receive queries and ensure proper error handling and rate limiting to prevent overuse of the API

# Decentralised eCommerce

Build [decentralised applications](https://bagisto.com/en/services/blockchain-commerce/) with Bagisto on popular blockchains like Ethereum and Solana by integrating smart contracts with the eCommerce platform. You can have decentralised marketplaces, [NFT marketplaces](https://bagisto.com/en/nft-marketplace/), and decentralised e-signing with the laravel eCommerce system.

![Decentralized Ecommerce Example Screens](https://raw.githubusercontent.com/bagisto/temp-media/master/decentralised-ecommerce.png)

# Commerce For Every Need

![Commerce Store Examples](https://raw.githubusercontent.com/bagisto/temp-media/master/every-need.png)

With Bagisto, you can easily create use cases for various commerce needs like Marketplaces, PWA, Native Mobile Apps, Multi-Tenants systems, Blockchain and many more.

# Built In Extensions

![200+ Prebuilt Extensions](https://raw.githubusercontent.com/bagisto/temp-media/master/built_in_extension.png)

Make use of 200+ Bagisto pre-built extensions from [Bagisto Extension Marketplace](https://bagisto.com/en/extensions/)

# Community

![Forum and Facebook Communities](https://raw.githubusercontent.com/bagisto/temp-media/master/community.png)

Get Bagisto support on [Facebook Group](https://www.facebook.com/groups/bagisto) and [Forum](https://forums.bagisto.com/)
Would like to help us build the most developer-friendly E-Commerce platform? Start by reading our [Contributing Guide](https://github.com/bagisto/bagisto/blob/2.4/.github/CONTRIBUTING.md)!

# License

Bagisto is a fully open-source Laravel eCommerce framework that will always remain free under the [MIT License](https://github.com/bagisto/bagisto/blob/2.4/LICENSE).

# Security Vulnerabilities

If you think that you have found a security issue in Bagisto, please do not use the issue tracker and do not post it publicly. Instead, all security issues must be sent to [mailto:support@bagisto.com](mailto:support@bagisto.com).

# Contributors

This project is on [Open Collective](https://opencollective.com/bagisto), and it exists thanks to the people who contribute.

<a href="https://github.com/bagisto/bagisto/graphs/contributors"><img src="https://opencollective.com/bagisto/contributors.svg?width=890&button=false"/></a>

# Backers

Thank you to all our backers! 🙏

<a href="https://opencollective.com/bagisto" target="_blank"><img src="https://opencollective.com/bagisto/backers.svg?width=890"></a>

# Sponsors

Support this project by becoming a sponsor. Your logo will show up here with a link to your website.

<a href="https://opencollective.com/bagisto" target="_blank"><img src="https://opencollective.com/bagisto/sponsors.svg?width=890&isActive=true"></a>
