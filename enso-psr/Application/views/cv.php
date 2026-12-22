<?php
/** @var string $html */
/** @var string $lang */
/** @var bool   $pdf   true when rendering the PDF edition (no CDN assets, print styles, no toolbar) */
/** @var string $description  plain-text summary paragraph for meta tags */
$lang = $lang ?? 'en';
$pdf = $pdf ?? false;
$description = $description ?? '';

$base = 'https://sadovnikov.space';
$self = $lang === 'ru' ? '/default/cv-ru' : '/default/cv';

// who this page is about (schema.org Person + Open Graph profile)
$person = [
    'name'      => $lang === 'ru' ? 'Антон Садовников' : 'Anton Sadovnikov',
    'altName'   => $lang === 'ru' ? 'Anton Sadovnikov' : 'Антон Садовников',
    'first'     => $lang === 'ru' ? 'Антон' : 'Anton',
    'last'      => $lang === 'ru' ? 'Садовников' : 'Sadovnikov',
    'jobTitle'  => 'CTO / Lead Backend Developer',
    'email'     => 'sadovnikoff@gmail.com',
    'username'  => 'siddthartha',
    'city'      => $lang === 'ru' ? 'Бангкок' : 'Bangkok',
    'country'   => 'TH',
    'sameAs'    => [
        'https://github.com/siddthartha',
        'https://www.linkedin.com/in/anton-sadovnikov-developer',
        'https://t.me/siddthartha',
    ],
    'languages' => ['en', 'ru', 'uk'],
    'alumniOf'  => $lang === 'ru'
        ? 'Восточноукраинский национальный университет им. Владимира Даля'
        : 'Volodymyr Dahl East Ukrainian National University',
];

$jsonLd = [
    '@context'      => 'https://schema.org',
    '@type'         => 'Person',
    'name'          => $person['name'],
    'alternateName' => $person['altName'],
    'jobTitle'      => $person['jobTitle'],
    'description'   => $description,
    'email'         => 'mailto:' . $person['email'],
    'url'           => $base . $self,
    'address'       => ['@type' => 'PostalAddress', 'addressLocality' => $person['city'], 'addressCountry' => $person['country']],
    'sameAs'        => $person['sameAs'],
    'knowsLanguage' => $person['languages'],
    'alumniOf'      => ['@type' => 'CollegeOrUniversity', 'name' => $person['alumniOf']],
];

$e = fn (string $s): string => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');

// cross-link to the other language edition
$switch = $lang === 'ru'
    ? ['href' => '/default/cv',    'label' => 'English version', 'hreflang' => 'en']
    : ['href' => '/default/cv-ru', 'label' => 'Русская версия',  'hreflang' => 'ru'];

$title = $lang === 'ru' ? 'Резюме - Антон Садовников' : 'CV - Anton Sadovnikov';
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang) ?>">
<head><title><?= $title ?></title>
<?php if ($pdf): ?>
    <style>
        @page { margin: 14mm 15mm; }
        body { font-family: "DejaVu Sans", sans-serif; font-size: 9.5pt; line-height: 1.4; color: #222; }
        h1 { font-size: 20pt; margin: 0 0 2pt 0; }
        h2 { font-size: 13pt; margin: 14pt 0 6pt 0; padding-bottom: 2pt; border-bottom: 1px solid #ccc; }
        h3 { font-size: 10.5pt; margin: 10pt 0 3pt 0; }
        h4 { font-size: 9.5pt; margin: 8pt 0 3pt 0; }
        p { margin: 0 0 6pt 0; }
        ul { margin: 0 0 6pt 0; padding-left: 14pt; }
        li { margin: 0 0 2pt 0; }
        a { color: #0366d6; text-decoration: none; }
        /* link marker: U+2197, present in DejaVu Sans (the link emoji U+1F517 is not) */
        a[href^="http"]:before { content: "\2197\00a0"; }
        hr { border: 0; border-top: 1px solid #ccc; margin: 8pt 0; }
        code { font-family: "DejaVu Sans Mono", monospace; font-size: 8pt; background: #f0f0f0; padding: 0 2pt; }
        table { border-collapse: collapse; width: 100%; margin: 0 0 8pt 0; }
        th, td { border: 1px solid #ccc; padding: 3pt 5pt; vertical-align: top; text-align: left; }
        th { background: #f4f4f4; }
        i.fa-solid, i.fa-brands { display: none; }
    </style>
<?php else: ?>
    <meta charset="utf-8" />
    <meta name="description" content="<?= $e($description) ?>" />
    <meta name="author" content="<?= $e($person['name']) ?>" />
    <link rel="canonical" href="<?= $base . $self ?>" />
    <link rel="alternate" hreflang="en" href="<?= $base ?>/default/cv" />
    <link rel="alternate" hreflang="ru" href="<?= $base ?>/default/cv-ru" />
    <link rel="alternate" hreflang="x-default" href="<?= $base ?>/default/cv" />
    <link rel="alternate" type="application/pdf" href="<?= $base . $self ?>?format=pdf" />

    <meta property="og:type" content="profile" />
    <meta property="og:title" content="<?= $e($title) ?>" />
    <meta property="og:description" content="<?= $e($description) ?>" />
    <meta property="og:url" content="<?= $base . $self ?>" />
    <meta property="og:locale" content="<?= $lang === 'ru' ? 'ru_RU' : 'en_US' ?>" />
    <meta property="og:locale:alternate" content="<?= $lang === 'ru' ? 'en_US' : 'ru_RU' ?>" />
    <meta property="profile:first_name" content="<?= $e($person['first']) ?>" />
    <meta property="profile:last_name" content="<?= $e($person['last']) ?>" />
    <meta property="profile:username" content="<?= $e($person['username']) ?>" />
    <meta name="twitter:card" content="summary" />
    <meta name="twitter:title" content="<?= $e($title) ?>" />
    <meta name="twitter:description" content="<?= $e($description) ?>" />

    <script type="application/ld+json"><?= json_encode($jsonLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) ?></script>

    <meta name="color-scheme" content="light dark" />
<!--    <link rel="stylesheet" href="https://markdowncss.github.io/retro/css/retro.css" type="text/css" />-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/flexboxgrid/6.3.1/flexboxgrid.min.css" type="text/css" />
    <link rel="stylesheet" href="https://sindresorhus.com/github-markdown-css/github-markdown.css" type="text/css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" type="text/css" />
    <style>
        /* contact icons in the header */
        .markdown-body .fa-solid,
        .markdown-body .fa-brands {
            font-size: 90%;
            opacity: .85;
        }
        /* link marker before every web link; header contacts already carry their own icons */
        main.markdown-body a[href^="http"]:not(i + a)::before {
            content: "\2197\00a0";
            opacity: .75;
        }
        body {
            font-family: monospace;
            margin: 1rem 0 1rem 0;
            padding: 18px;
            max-width: fit-content;
        }
        code {
            padding: .2em .4em;
            margin: 0;
            font-size: 85%;
            background-color: #333;
            border-radius: 5px;
        }
        .lang-switch {
            position: absolute;
            top: 1rem;
            right: 1rem;
            margin: 0;
            padding: .2em .6em;
            font-size: 85%;
            background: none;
        }
    </style>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
<?php endif; ?>
</head>
<body>
<?php if ($pdf): ?>
<?= $html; ?>
<?php else: ?>
<p class="markdown-body lang-switch"><a href="<?= $self ?>?format=pdf" download title="<?= $lang === 'ru' ? 'Скачать PDF' : 'Download PDF' ?>"><i class="fa-solid fa-file-pdf"></i> PDF</a> · <a href="<?= $switch['href'] ?>" hreflang="<?= $switch['hreflang'] ?>" rel="alternate"><?= $switch['label'] ?></a></p>
<div class="row around-xs">
    <div class="col-xs-10">
        <main class="markdown-body box"><?= $html; ?></main>
<!--        <div class="markdown-body box">-->
<!--            <h4>Donate my work (USDT / TRC20)</h4>-->
<!--            <img alt="USDT/TRC20" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAJYAAACWAQMAAAAGz+OhAAAABlBMVEX///8AAABVwtN+AAABL0lEQVR42uzUMYoDMQwFUIEKX0rga6kIyDCFr2XQpVwI/qLZzO6mjWa7KG7yGnukj+hT/1EGbCUlxupAlE3zqFL3ECKpm21tux3wkB73mA216Os+m4iOm4xItU04Xvvyrp0zUn2IyOvc3rTzHqUH//lfMc0u5JszQkvKZthkg4jhHj3KRqo2d8sJ+XVHxdoc1OYcHXBfVDZtADAPd1/8xIo1jAxRCK8eHGWjtlXb4GzCT19utgzBIDUPBp59qZjmlxiC3f3CkrWdykHswXWjNrfNjLz0RVK3fDRwZAzgUTbDzN+xOPO1yva9K2cICQnX7dxrdmZI+pKy6TkmtdyR1x0ls61qCOHfrVu1BoyeuuQWI7IjSDKVdctjm+FYd9g5o9wRIRx9le1ThfoKAAD//yQvhLTrCA8oAAAAAElFTkSuQmCC" />-->
<!--        </div>-->
    </div>
</div>
<?php endif; ?>

</body>
</html>
