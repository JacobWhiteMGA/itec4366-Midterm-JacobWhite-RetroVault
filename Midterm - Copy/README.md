# RetroVault

RetroVault is a PHP-based video game discovery website that uses an external API to display information about classic and popular games. Users can search for games and view details such as release date, platform, developer, and cover artwork.

## Features

- Search video games
- View detailed game information
- Display game artwork
- Show platform and developer data
- Responsive Bootstrap 5 design

## Technologies

- PHP
- Bootstrap 5
- HTML/CSS
- JSON API Data
- TheGamesDB API
- XAMPP

## API

RetroVault uses TheGamesDB API to retrieve video game information. PHP processes the JSON data from the API and displays it through the website.

## Project Structure

```
RetroVault/
├── index.php
├── gamelist.php
├── game.php
├── about.php
├── _src/
│   ├── config.php
│   ├── functions.php
│   ├── header.php
│   ├── nav.php
│   └── footer.php
└── _assets/
    └── _css/
        └── style.css
```

## Setup

1. Install XAMPP.
2. Place the project in the `htdocs` folder.
3. Add your TheGamesDB API key in `_src/config.php`.
4. Start Apache and open the site through localhost.

## AI Usage

AI tools were used to help with brainstorming, debugging, understanding API responses, and improving design. All code was tested, modified, and adapted during development.

## Future Improvements

- Add more filtering options
- Add featured games
- Add additional game information