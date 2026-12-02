# Mettapage

Mettapage is a private dedication: the date, who you included, and the words you offered at the end of the sit.

![List in Mettapage](docs/screenshots/list.svg)

![Form in Mettapage](docs/screenshots/form.svg)

![Pocket view of Mettapage](docs/screenshots/pocket.svg)

Mettapage is a Buddhism desk for **Buddhist Prayer Journal**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Journal** and **Circle**.

## The practice

8 December 2026 is Bodhi Day for several Mahayana and Japanese communities, marking the Buddha's awakening. Vesak was observed earlier in 2026 and the date is not the same in every country. Theravada, Mahayana, and Vajrayana calendars are stored side by side here, not collapsed into one feast.

In Mettapage, that week is not a banner. You open **Journal** and write **Page** while the date is still true. Mettapage is a private dedication: the date, who you included, and the words you offered at the end of the sit.

## Visuals

The three pictures are this product. The list shows saved journal rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Fields

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Page | `page_title` | string | written by the steward |
| Date | `offered_on` | date | written by the steward |
| Included | `included_who` | string | written by the steward |
| Minutes | `minutes` | int | written by the steward |
| Private | `private` | bool | written by the steward |
| Tradition | `tradition` | select | theravada, mahayana, vajrayana |
| Words | `words` | text | written by the steward |

**Page.** On the Journal form this is the string a steward fills for Mettapage. A saved example from the seeder looks like: Page 1.

**Date.** On the Journal form this is the date a steward fills for Mettapage. A saved example from the seeder looks like: 2026-12-02.

**Included.** On the Journal form this is the string a steward fills for Mettapage. A saved example from the seeder looks like: Included 1.

**Minutes.** On the Journal form this is the int a steward fills for Mettapage. A saved example from the seeder looks like: 3.

**Private.** On the Journal form this is the bool a steward fills for Mettapage. A saved example from the seeder looks like: yes.

**Tradition.** On the Journal form this is the select a steward fills for Mettapage. A saved example from the seeder looks like: theravada.

**Words.** On the Journal form this is the text a steward fills for Mettapage. A saved example from the seeder looks like: Notes for words on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Seeded records

| Page | Date | Included | Minutes | Private | Tradition | Words |
| --- | --- | --- | --- | --- | --- | --- |
| Page 1 | 2026-12-02 | Included 1 | 3 | yes | theravada | Notes for words on record 1. |
| Page 2 | 2026-12-03 | Included 2 | 7 | no | mahayana | Notes for words on record 2. |
| Page 3 | 2026-12-04 | Included 3 | 11 | yes | vajrayana | Notes for words on record 3. |

The seeder writes these three rows, plus three people on the circle desk, so the admin is not an empty shell the first time you sign in.

## The circle

**Circle** keeps the people around the practice: name, role, center, a way to reach them, whether they are active, and a short note. Roles for this faith are sitter, teacher, novice, supporter, guest. A record in Journal can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Run

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## Admin walk

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts journal rows and circle.
3. Open **Journal**. Edit a seeded row or create one.
4. Fill Page, Date, Included, Minutes, Private, Tradition, Words.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Circle** and check that the people on the rota are still marked active.

## Kept local

Festival dates differ by country and by Theravada, Mahayana, or Vajrayana practice. The tradition is a field on the record for that reason.

Mettapage does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Ahead

- Export `metta_pages` when a household asks for its own copy.
- Remind stewards the day before a dated **Date** falls due.
- Let two people edit the same Mettapage row without overwriting each other’s last note.
- Keep a weekly digest that lists open journal rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

