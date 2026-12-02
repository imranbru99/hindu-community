# Satsanghall

Satsanghall names a satsang, the text being read, the host, and the next evening the circle will meet.

![List in Satsanghall](docs/screenshots/list.svg)

![Form in Satsanghall](docs/screenshots/form.svg)

![Pocket view of Satsanghall](docs/screenshots/pocket.svg)

Satsanghall is a Hinduism desk for **Hindu Community**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Satsang** and **Families**.

## December 2026

Diwali 2026 fell on 8 November. Early December is Margashirsha, after the lamps, with Pausha and Makar Sankranti still ahead in January 2027. A temple office still takes tithi and nakshatra from its local panchang, not from a single national clock.

In Satsanghall, that week is not a banner. You open **Satsang** and write **Circle** while the date is still true. Satsanghall names a satsang, the text being read, the host, and the next evening the circle will meet.

## How it looks

The three pictures are this product. The list shows saved satsang rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Columns

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Circle | `circle_name` | string | written by the steward |
| Text | `text_name` | string | written by the steward |
| Host | `host_name` | string | written by the steward |
| Next | `next_on` | date | written by the steward |
| Seats | `seats` | int | written by the steward |
| Bhajan included | `bhajan` | bool | written by the steward |
| Topic | `topic` | text | written by the steward |

**Circle.** On the Satsang form this is the string a steward fills for Satsanghall. A saved example from the seeder looks like: Circle 1.

**Text.** On the Satsang form this is the string a steward fills for Satsanghall. A saved example from the seeder looks like: Text 1.

**Host.** On the Satsang form this is the string a steward fills for Satsanghall. A saved example from the seeder looks like: Host 1.

**Next.** On the Satsang form this is the date a steward fills for Satsanghall. A saved example from the seeder looks like: 2026-12-02.

**Seats.** On the Satsang form this is the int a steward fills for Satsanghall. A saved example from the seeder looks like: 3.

**Bhajan included.** On the Satsang form this is the bool a steward fills for Satsanghall. A saved example from the seeder looks like: yes.

**Topic.** On the Satsang form this is the text a steward fills for Satsanghall. A saved example from the seeder looks like: Notes for topic on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## A worked example

| Circle | Text | Host | Next | Seats | Bhajan included | Topic |
| --- | --- | --- | --- | --- | --- | --- |
| Circle 1 | Text 1 | Host 1 | 2026-12-02 | 3 | yes | Notes for topic on record 1. |
| Circle 2 | Text 2 | Host 2 | 2026-12-03 | 7 | no | Notes for topic on record 2. |
| Circle 3 | Text 3 | Host 3 | 2026-12-04 | 11 | yes | Notes for topic on record 3. |

The seeder writes these three rows, plus three people on the families desk, so the admin is not an empty shell the first time you sign in.

## Families

**Families** keeps the people around the practice: name, role, temple, a way to reach them, whether they are active, and a short note. Roles for this faith are family, priest, volunteer, student, guest. A record in Satsang can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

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
2. Sign in. The dashboard counts satsang rows and families.
3. Open **Satsang**. Edit a seeded row or create one.
4. Fill Circle, Text, Host, Next, Seats, Bhajan included, Topic.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Families** and check that the people on the rota are still marked active.

## Boundaries

Tithi changes with the panchang used by the temple. This desk stores the observance you are keeping. It does not compute planetary positions.

Satsanghall does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Next

- Export `satsang_nights` when a household asks for its own copy.
- Remind stewards the day before a dated **Text** falls due.
- Let two people edit the same Satsanghall row without overwriting each other’s last note.
- Keep a weekly digest that lists open satsang rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

