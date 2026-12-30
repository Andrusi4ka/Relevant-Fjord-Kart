<img src="docs/icon.svg" width="96" alt="" align="right">

# Relevant Fjord Kart

An interactive sea map of Sunnhordland, Norway, for WordPress: choose a stop, and a boat sails the route from Leirvik while the picture and the text change. The map is part of the plugin: no API key, no requests to other sites.

## Screenshots

![The map on a page](docs/screenshot-1.png)
![A stop in its editor: click in the map to place it](docs/screenshot-2.png)
![The list of stops](docs/screenshot-3.png)
![Settings: the shortcode and who has access](docs/screenshot-4.png)
![Settings: colours and text, with a preview](docs/screenshot-5.png)

## Use

1. Install `relevant-fjord-kart.zip` from the [latest release](https://github.com/Andrusi4ka/Relevant-Fjord-Kart/releases/latest).
2. Put `[fjord_kart]` on a page. `bredde="full"` makes it full width, `start="langfoss"` opens it on a stop.
   `[fjord_turer havn="leirvik" gruppe="turer" farge="lys"]` shows the tours from a harbour instead; `gruppe` and `farge` are optional.
3. Edit the stops under **Fjord Kart**. A stop can have a button with its own text and link.
4. Choose the colours, the height for each screen, the texts and the look of the button under **Fjord Kart → Innstillinger**. The guide, in Norwegian, is there too, under **Hjelp**.

Deleting the plugin removes its stops and settings. Pictures stay in the media library.

## Code

| Folder | What is in it |
| --- | --- |
| `includes/` | One class per file: the stops, access, the look, the shortcode, updates |
| `includes/admin/` | The admin screens |
| `templates/` | HTML only |
| `assets/js/map/`, `assets/js/admin/` | The map on the page and the admin scripts |
| `assets/data/` | The coast and the routes, generated |
| `assets/vendor/pickr/` | [Pickr](https://github.com/Simonwep/pickr) 1.9.1 (MIT), the colour picker in the admin, unchanged |
| `beacon/`, `vendor/` | Shared with Relevant's other plugins, unchanged |

Tests: `php tests/run.php`. A release is made by pushing a tag `vX.Y.Z` that matches the version in the main file and in `readme.txt`.

Coast line: © OpenStreetMap contributors (ODbL). The routes are schematic, not for navigation.

## Reports to Relevant

Once a day, and when one of Relevant's plugins is installed, updated, activated, deactivated or deleted, the site tells Relevant AS its address, its WordPress and PHP versions, the plugin's version and the newer one WordPress offers, how many users of each role have access, and the role (never the name) of the user behind the change; also what the plugin says of itself: its description, author, requirements, latest changes and the pictures of its README. This is how Relevant knows where a fix is needed. Relevant can ask the site to report or to update the plugin. Nothing runs on the site's own pages.

See [beacon/README.md](beacon/README.md).
