# Profile Card Generator 

 implementing a dynamic Profile Card Generator in PHP with a dark theme using black, purple, blue, and baby blue accents.

## Features

- Associative array (`$people`) of 5 team members, including **Yara Hazem Sowan** (`Manager`) with skills: `HTML`, `Flutter`, `Java`, `CSS`, `JS`, and `Python`.
- Role-based color mapping via `getCardColor(string $role)` using `match`.
- Card rendering via `renderCard(array $person)` with `foreach` skill badges and `htmlspecialchars` escaping.
- Stats summary using `count($people)` (total before filtering) and `date("F j, Y")`.
- Name search and filtering via `GET` (`?search=...`) using `array_filter` and `stripos`.

## Project Structure

```text
profile-card/
├── cards.php
├── photo.jpg
└── README.md
