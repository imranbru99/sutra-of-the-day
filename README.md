# Suttaday

Suttaday files one sutta or sutra for the day, the collection, and the line the group will read aloud.

![List in Suttaday](docs/screenshots/list.svg)

![Form in Suttaday](docs/screenshots/form.svg)

![Pocket view of Suttaday](docs/screenshots/pocket.svg)

Suttaday is a Buddhism desk for **Sutra of the Day**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Sutras** and **Circle**.

## December 2026

8 December 2026 is Bodhi Day for several Mahayana and Japanese communities, marking the Buddha's awakening. Vesak was observed earlier in 2026 and the date is not the same in every country. Theravada, Mahayana, and Vajrayana calendars are stored side by side here, not collapsed into one feast.

In Suttaday, that week is not a banner. You open **Sutras** and write **Text** while the date is still true. Suttaday files one sutta or sutra for the day, the collection, and the line the group will read aloud.

## How it looks

The three pictures are this product. The list shows saved sutras rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Columns

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Text | `sutta_name` | string | written by the steward |
| Collection | `collection` | string | written by the steward |
| Shown | `shown_on` | date | written by the steward |
| Line to read | `aloud_line` | string | written by the steward |
| Tradition | `tradition` | select | theravada, mahayana |
| Read aloud | `read_aloud` | bool | written by the steward |
| Note | `note` | text | written by the steward |

**Text.** On the Sutras form this is the string a steward fills for Suttaday. A saved example from the seeder looks like: Text 1.

**Collection.** On the Sutras form this is the string a steward fills for Suttaday. A saved example from the seeder looks like: Collection 1.

**Shown.** On the Sutras form this is the date a steward fills for Suttaday. A saved example from the seeder looks like: 2026-12-02.

**Line to read.** On the Sutras form this is the string a steward fills for Suttaday. A saved example from the seeder looks like: Line to read 1.

**Tradition.** On the Sutras form this is the select a steward fills for Suttaday. A saved example from the seeder looks like: theravada.

**Read aloud.** On the Sutras form this is the bool a steward fills for Suttaday. A saved example from the seeder looks like: yes.

**Note.** On the Sutras form this is the text a steward fills for Suttaday. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## A worked example

| Text | Collection | Shown | Line to read | Tradition | Read aloud | Note |
| --- | --- | --- | --- | --- | --- | --- |
| Text 1 | Collection 1 | 2026-12-02 | Line to read 1 | theravada | yes | Notes for note on record 1. |
| Text 2 | Collection 2 | 2026-12-03 | Line to read 2 | mahayana | no | Notes for note on record 2. |
| Text 3 | Collection 3 | 2026-12-04 | Line to read 3 | theravada | yes | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the circle desk, so the admin is not an empty shell the first time you sign in.

## Circle

**Circle** keeps the people around the practice: name, role, center, a way to reach them, whether they are active, and a short note. Roles for this faith are sitter, teacher, novice, supporter, guest. A record in Sutras can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## Daily use

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts sutras rows and circle.
3. Open **Sutras**. Edit a seeded row or create one.
4. Fill Text, Collection, Shown, Line to read, Tradition, Read aloud, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Circle** and check that the people on the rota are still marked active.

## Boundaries

Festival dates differ by country and by Theravada, Mahayana, or Vajrayana practice. The tradition is a field on the record for that reason.

Suttaday does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Next

- Export `sutta_cards` when a household asks for its own copy.
- Remind stewards the day before a dated **Collection** falls due.
- Let two people edit the same Suttaday row without overwriting each other’s last note.
- Keep a weekly digest that lists open sutras rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

