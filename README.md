# Qiblaline

Qiblaline saves a place you pray, the compass bearing toward the Kaaba, and the method that produced that bearing.

![List in Qiblaline](docs/screenshots/list.svg)

![Form in Qiblaline](docs/screenshots/form.svg)

![Pocket view of Qiblaline](docs/screenshots/pocket.svg)

Qiblaline is a Islam desk for **Qibla Direction Finder**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Qibla** and **Households**.

## The work this week

3 December 2026 is 23 Jumada al-Thani 1448 on the Umm al-Qura table published by Islamic Relief, and Rajab begins around 10 December. Ramadan 1447 was kept in February and March 2026. Ramadan 1448 is expected to start on the evening of 7 February 2027, still subject to local moon sighting. Prayer times follow the method a city actually uses: Umm al-Qura, Muslim World League, ISNA, Egyptian, or Karachi.

In Qiblaline, that week is not a banner. You open **Qibla** and write **Place** while the date is still true. Qiblaline saves a place you pray, the compass bearing toward the Kaaba, and the method that produced that bearing.

## Screens

The three pictures are this product. The list shows saved qibla rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## What the desk stores

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Place | `place_name` | string | written by the steward |
| Bearing | `bearing` | string | written by the steward |
| Checked | `fixed_on` | date | written by the steward |
| Method | `method_name` | select | great_circle, mosque_mark, known_qibla |
| Confirmed in the room | `confirmed` | bool | written by the steward |
| City | `city_name` | string | written by the steward |
| How you checked | `note` | text | written by the steward |

**Place.** On the Qibla form this is the string a steward fills for Qiblaline. A saved example from the seeder looks like: Place 1.

**Bearing.** On the Qibla form this is the string a steward fills for Qiblaline. A saved example from the seeder looks like: Bearing 1.

**Checked.** On the Qibla form this is the date a steward fills for Qiblaline. A saved example from the seeder looks like: 2026-12-02.

**Method.** On the Qibla form this is the select a steward fills for Qiblaline. A saved example from the seeder looks like: great circle.

**Confirmed in the room.** On the Qibla form this is the bool a steward fills for Qiblaline. A saved example from the seeder looks like: yes.

**City.** On the Qibla form this is the string a steward fills for Qiblaline. A saved example from the seeder looks like: City 1.

**How you checked.** On the Qibla form this is the text a steward fills for Qiblaline. A saved example from the seeder looks like: Notes for how you checked on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Three saved rows

| Place | Bearing | Checked | Method | Confirmed in the room | City | How you checked |
| --- | --- | --- | --- | --- | --- | --- |
| Place 1 | Bearing 1 | 2026-12-02 | great circle | yes | City 1 | Notes for how you checked on record 1. |
| Place 2 | Bearing 2 | 2026-12-03 | mosque mark | no | City 2 | Notes for how you checked on record 2. |
| Place 3 | Bearing 3 | 2026-12-04 | known qibla | yes | City 3 | Notes for how you checked on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## People beside the record

**Households** keeps the people around the practice: name, role, masjid, a way to reach them, whether they are active, and a short note. Roles for this faith are household, imam, teacher, student, guest. A record in Qibla can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## A steward's hour

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts qibla rows and households.
3. Open **Qibla**. Edit a seeded row or create one.
4. Fill Place, Bearing, Checked, Method, Confirmed in the room, City, How you checked.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Honest limits

Moon sighting can move Ramadan, Shawwal, and Dhul Hijjah by a day. Calculation methods for salah differ by city. This desk stores the method and the time you used. It does not issue a fatwa.

Qiblaline does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## What can be added later

- Export `qibla_fixes` when a household asks for its own copy.
- Remind stewards the day before a dated **Bearing** falls due.
- Let two people edit the same Qiblaline row without overwriting each other’s last note.
- Keep a weekly digest that lists open qibla rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

