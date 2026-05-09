# CV Website

A small website for display my CV. I made this project for EPITECH , web class.
Stack : HTML, CSS, vanilla JavaScript, PHP and MySQL, all run in Docker For my bachelor 2 admission.

## How to launch

You need Docker. From the project folder :

```
docker compose up --build
```

Then open http://localhost:8080 in your browser. By default it redirect to user id 1, which is me.

To stop the containers :
```
docker compose down
```

If you change `schema.sql` you have to remove the volume too, otherwise MySQL keep the old data :
```
docker compose down -v
docker compose up --build
```

## What it does

- A view page (`view.php`) that show the CV : profile sidebar, experiences, educations and skills
- An edit page (`edit.php`) with forms to add / update / delete things
- Sections are collapsible, click on the title to close them
- Responsive : works on mobile, tablet and desktop
- Small animation on the skill bars when the page load

## How the code is organized

```
backend/              only php, no html inside
  db.php              pdo connection + safeOut() and prettyMonth() helpers
  render.php          renderTpl() : load an html file and replace {{TOKENS}}
  users.php  experiences.php  educations.php  skills.php
  skill_hints.php     list of suggestions for the skill input

public/               web root served by apache
  index.php           redirect to view.php?user_id=1
  view.php            controller for the CV page
  edit.php            controller for the edit page (also handle the POST)
  templates/          all the html, no php tags inside
    show.html  edit.html  not_found.html
    parts/            small reusable pieces (one row, one form, etc.)
  assets/css/style.css
  assets/js/main.js

database/
  schema.sql          tables + my CV as the seed
```

The idea is that the PHP only build the data, then call `renderTpl()` who load a html file and replace the `{{TOKENS}}`. So there is no `<?php` inside the html files, and no html string inside the php files. For me it's more clean than to mix the two like in a normal php template.

## URLs

- `/` → redirect to my CV
- `/view.php?user_id=1` → see the CV
- `/edit.php?user_id=1` → edit the CV

## Database

MySQL 8 with 4 tables : `users`, `experiences`, `educations`, `skills`. All linked by `user_id` with `ON DELETE CASCADE`, so if you delete a user it delete his experiences / educations / skills too.

Login is in `docker-compose.yml` (yes I know its not really a good practice to put the password in the file, but for a school project it's ok) :
- db name : `resume`
- user : `resume`
- password : `resume`

The charset is `utf8mb4` so the french accents work correctly (é, è, ç, à...). At first I had a problem because mysql was creating the volume with latin1, all the accents was broken (Pépite became PÃ©pite). Now the docker-compose force `utf8mb4` directly on the server with `--character-set-server=utf8mb4`.

## Some technical notes

- Every output go through `safeOut()` (a wrapper around `htmlspecialchars`) to avoid XSS
- Every SQL query use prepared statements with `?`, no string concatenation
- The edit page use the PRG pattern (Post-Redirect-Get) so when you refresh after a submit there is no popup who ask to resend the form
- The skill bar percent is stored in a `data-pct` attribute and the JS read it on load to animate the width from 0 to the value

## Stack

- PHP 8.2 with PDO
- MySQL 8
- Apache (inside the official `php:8.2-apache` image)
- HTML / CSS (no framework, just custom CSS with variables)
- Vanilla JS (no jquery, no bundler)
- Docker compose

That's all, normaly it works out of the box. If something is broken, first thing to try is :

```
docker compose down -v
docker compose up --build
```

It fix like 90% of the problems.
