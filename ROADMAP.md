# astral-forum — Roadmap produit

> **1.2.0** livré (2026-12-04) — Markdown · seed · polish · canvas pale · nova-design ^1.2.

## Jalons

| Version | Focus |
|---------|--------|
| **0.1.0** | Forums, sujets, posts, FAQ modérée, UI nova-maroon |
| **0.2.0** | Édition / soft-delete posts + throttle (auth-extra) |
| **0.3.0** | Recherche + rôle Moderateur / permissions |
| **0.4.0** | Notifications, compteurs/cache, FAQ configurable |
| **0.5.0** | UI Nova Maroon Light (home + admin shell) |
| **0.5.1** | Polish formulaires / nav compte / admin forums |
| **1.0.0** | Setup identité 1re visite admin · CI · docs · politique comptes · FAQ rédacteur |

## Setup communauté (1.0 — figé)

**Quand :** première visite **admin** (pas CLI).

| # | Champ | Règle |
|---|--------|--------|
| 1 | Nom communauté | Ex. *La communauté des jardiniers en permaculture* |
| 2 | Tagline / accroche home | Phrase d’accueil |
| 3 | Forum **général** | Nom **figé** « Forum général » — seule la **description** est éditable |

**FAQ :** toujours alignée sur le thème de la communauté. Libellé **FAQ** stable ; description dérivée du thème.

**Modèle FAQ (figé) :** membre **rédige** (Sujet + Rédiger la FAQ) ; admin publie / demande un complément / refuse ; publiée = lecture seule.

Hors wizard : couleurs, mails, atouts, forums spécialisés, logo.

## P0 — Indispensable 1.0 ✅

1. ~~Édition / suppression soft des posts~~ ✅ **0.2.0**
2. ~~Rôle Moderateur / permissions~~ ✅ **0.3.0**
3. Throttle écriture ✅ **0.2.0** · remember-me ✅
4. ~~Recherche paginée~~ ✅ **0.3.0**
5. ~~Profil auteur sur les messages~~ ✅ **0.4.0**
6. ~~CI GitHub Actions + PHPUnit~~ ✅
7. ~~Anonymisation compte~~ ✅
8. ~~Docs 1.0~~ ✅ `docs/INSTALL.md` · `docs/FAQ.md`
9. ~~Setup 1re visite admin~~ ✅ `/admin/setup`

## Lot 2.3 (feuille 2.2) — ✅ **1.2.0**

| # | Item | Statut |
|---|------|--------|
| 10 | Markdown assaini + `/help/markdown` + `docs/MARKDOWN.md` | ✅ |
| 13 | Polish UI (empty states, breadcrumbs, `.markdown-body`, canvas pale) | ✅ |
| 14 | Seed démo `php bin/seed-demo-content.php` | ✅ |

SPEC : `astral-informations/.../SPEC-2.3-produit.md`

Déjà livré en P1 avant 1.0 :

9. ~~Abonnements / notifications e-mail~~ ✅ **0.4.0**
11. ~~Compteurs + cache listes~~ ✅ **0.4.0**
12. ~~FAQ configurable + resoumission~~ ✅ **0.4.0** (+ modèle rédacteur **1.0.0**)

## Après (1.1+)

15. ~~Nova Design package (`astral-nova-design`)~~ ✅ **2.2 Phase 2.1** — forum **100 % Nova**
16. Digests async (worker)
18. Pièces jointes
19. Multi-langue
20. API REST
21. Logo / presets couleur / atouts home éditables

## Hors périmètre

Paiement, PayPal, shipping, twide, **IA « transformer en Markdown »**.
