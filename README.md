CurvatureSite
=============

This program generates a set of static `index.html` files and associated resources
to improve browsing of a directory-tree of Curvature `.kml`/`.kmz` files.

The HTML files will be written to the target directory to be intermingled with the
`.kml`/`.kmz` files. Afterward, the target directory will be suitable for serving
from any web host or mirror without need for server-side processing.

Requirements
------------
PHP 8.2 or later, [Composer](https://getcomposer.org/download/), and `rsync`.

Installation
------------
Install the dependencies (Twig 3) by running this in this directory:

    composer install

Usage
-----

    ./create_indices [<target directory>]

The target directory defaults to `../CurvatureData/kml`, next to this
directory. `index.html` and one page per region are written throughout the
tree, and `resources/` is copied into the top of it.
