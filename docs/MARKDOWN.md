# Markdown — guide utilisateur Astral Forum

Les messages (sujets, réponses) et les FAQ acceptent le **Markdown**. L’HTML brut est ignoré (sécurité).

## Titres

```md
## Titre de section
### Sous-titre
```

## Mise en forme

```md
**gras** · *italique* · `code en ligne`
```

## Listes

```md
- point A
- point B

1. première étape
2. deuxième étape
```

## Liens

```md
[Texte du lien](https://exemple.org)
```

## Citations

```md
> Une remarque ou extrait.
```

## Blocs de code

\`\`\`php
<?php
echo 'Hello';
\`\`\`

Ou sans langage :

\`\`\`
commande --option
\`\`\`

## Tableaux

```md
| Colonne | Valeur |
|---------|--------|
| A       | 1      |
| B       | 2      |
```

## Conseils

- Préférez des paragraphes courts.
- Évitez de coller du HTML (`<script>`, `<iframe>`, etc.) : il sera retiré.
- Les titres de **sujet** restent du texte simple (pas de Markdown dans le titre).
