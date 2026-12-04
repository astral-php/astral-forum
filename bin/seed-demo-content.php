<?php

declare(strict_types=1);

/**
 * Seed contenu démo (sujets Markdown) — idempotent par slug de sujet.
 *
 * Prérequis : migrations + (recommandé) php bin/seed-demo-users.php
 *
 *   php bin/seed-demo-content.php
 */

$basePath = dirname(__DIR__);
$dbPath = $basePath . DIRECTORY_SEPARATOR . 'database' . DIRECTORY_SEPARATOR . 'forum.sqlite';

if (!is_file($dbPath)) {
    fwrite(STDERR, "DB introuvable : {$dbPath}\n");
    exit(1);
}

$pdo = new PDO('sqlite:' . $dbPath, null, null, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);

$now = date('Y-m-d H:i:s');

$userId = (int) ($pdo->query(
    "SELECT id FROM users WHERE role IN ('admin','moderator','user') ORDER BY CASE role WHEN 'admin' THEN 0 WHEN 'moderator' THEN 1 ELSE 2 END, id ASC LIMIT 1"
)->fetchColumn() ?: 0);

if ($userId < 1) {
    fwrite(STDERR, "Aucun utilisateur. Lancez d’abord : php bin/seed-demo-users.php\n");
    exit(1);
}

$generalId = (int) ($pdo->query("SELECT id FROM forums WHERE type = 'general' LIMIT 1")->fetchColumn() ?: 0);
if ($generalId < 1) {
    fwrite(STDERR, "Forum général introuvable (migrations ?).\n");
    exit(1);
}

$topics = [
    [
        'slug'  => 'bienvenue-markdown',
        'title' => 'Bienvenue — Markdown dans les messages',
        'body'  => <<<'MD'
## Pourquoi Markdown ?

Les messages du forum acceptent le **Markdown** : titres, listes, liens, code et tableaux.

### Exemple de liste

- Lisez le [guide Markdown](/help/markdown)
- Rédigez un message clair
- Citez du code si besoin

### Code

```bash
composer create-project astral-php/astral-forum mon-forum
```

> Astuce : l’HTML brut est retiré pour la sécurité.
MD,
    ],
    [
        'slug'  => 'premiere-question',
        'title' => 'Comment démarrer un sujet utile ?',
        'body'  => <<<'MD'
Un bon sujet contient :

1. **Contexte** — ce que vous essayez de faire
2. **Ce qui a été tenté** — commandes, versions
3. **Résultat attendu** vs obtenu

Exemple de tableau :

| Élément | Valeur |
|---------|--------|
| PHP | 8.3+ |
| App | astral-forum |

Merci de rester courtois et précis.
MD,
    ],
    [
        'slug'  => 'regles-communaute',
        'title' => 'Règles de la communauté (rappel)',
        'body'  => <<<'MD'
## Règles simples

- Respectez les autres membres
- Un sujet = une question / un thème
- Pas de spam ni de contenu hors sujet

Pour la FAQ : rédigez une **réponse complète** (pas seulement une question), puis l’équipe publie après revue.
MD,
    ],
];

$findTopic = $pdo->prepare('SELECT id FROM topics WHERE forum_id = :fid AND slug = :slug LIMIT 1');
$insertTopic = $pdo->prepare(
    'INSERT INTO topics (forum_id, user_id, title, slug, status, is_pinned, is_locked, last_post_at, created_at, updated_at)
     VALUES (:forum_id, :user_id, :title, :slug, \'published\', :pinned, 0, :last_post_at, :created_at, :updated_at)'
);
$insertPost = $pdo->prepare(
    'INSERT INTO posts (topic_id, user_id, content, status, created_at, updated_at)
     VALUES (:topic_id, :user_id, :content, \'published\', :created_at, :updated_at)'
);
$updateFirst = $pdo->prepare('UPDATE topics SET first_post_id = :pid WHERE id = :id');

$created = 0;
$skipped = 0;

foreach ($topics as $i => $item) {
    $findTopic->execute([':fid' => $generalId, ':slug' => $item['slug']]);
    if ($findTopic->fetchColumn() !== false) {
        echo "Skip topic {$item['slug']} (déjà présent)\n";
        $skipped++;
        continue;
    }

    $insertTopic->execute([
        ':forum_id'     => $generalId,
        ':user_id'      => $userId,
        ':title'        => $item['title'],
        ':slug'         => $item['slug'],
        ':pinned'       => $i === 0 ? 1 : 0,
        ':last_post_at' => $now,
        ':created_at'   => $now,
        ':updated_at'   => $now,
    ]);
    $topicId = (int) $pdo->lastInsertId();

    $insertPost->execute([
        ':topic_id'   => $topicId,
        ':user_id'    => $userId,
        ':content'    => $item['body'],
        ':created_at' => $now,
        ':updated_at' => $now,
    ]);
    $postId = (int) $pdo->lastInsertId();
    $updateFirst->execute([':pid' => $postId, ':id' => $topicId]);

    echo "Created topic {$item['slug']} (id {$topicId})\n";
    $created++;
}

$faqId = (int) ($pdo->query("SELECT id FROM forums WHERE type = 'faq' AND status = 'active' LIMIT 1")->fetchColumn() ?: 0);
if ($faqId > 0) {
    $faqSlug = 'faq-exemple-markdown';
    $findTopic->execute([':fid' => $faqId, ':slug' => $faqSlug]);
    if ($findTopic->fetchColumn() === false) {
        $faqBody = <<<'MD'
## Comment utiliser le Markdown ?

Consultez le [guide Markdown](/help/markdown) pour les titres, listes, liens et blocs de code.

Les FAQ publiées sont en **lecture seule**.
MD;
        $insertTopic->execute([
            ':forum_id'     => $faqId,
            ':user_id'      => $userId,
            ':title'        => 'Exemple FAQ — Markdown',
            ':slug'         => $faqSlug,
            ':pinned'       => 0,
            ':last_post_at' => $now,
            ':created_at'   => $now,
            ':updated_at'   => $now,
        ]);
        $topicId = (int) $pdo->lastInsertId();
        $insertPost->execute([
            ':topic_id'   => $topicId,
            ':user_id'    => $userId,
            ':content'    => $faqBody,
            ':created_at' => $now,
            ':updated_at' => $now,
        ]);
        $updateFirst->execute([':pid' => (int) $pdo->lastInsertId(), ':id' => $topicId]);
        echo "Created FAQ topic {$faqSlug} (id {$topicId})\n";
        $created++;
    } else {
        echo "Skip FAQ {$faqSlug} (déjà présent)\n";
        $skipped++;
    }
}

echo "\nDone — created={$created} skipped={$skipped}\n";
