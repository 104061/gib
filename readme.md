# make dump of db
## macOS/Linux:
* `sqlite3 data/db.sqlite .dump > data/db_dump.sql`
## Windows (PowerShell):
* `sqlite3 data\db.sqlite .dump > data\db_dump.sql`



# code for db dump recreate



## macOS/Linux:
* `rm -f data/db.sqlite`
* `sqlite3 data/db.sqlite < data/db_dump.sql`
## Windows (PowerShell):
* `Remove-Item -Force .\data\db.sqlite`
* `Get-Content data\db_dump.sql | sqlite3 data\db.sqlite`

## install sqlite3 onto windows:
* `winget install --id SQLite.SQLite --exact`
* add to path: `$env:PATH = "$env:LOCALAPPDATA\Microsoft\WinGet\Packages\SQLite.SQLite_Microsoft.Winget.Source_8wekyb3d8bbwe;$env:PATH"`

## how to rebuild the tailwind 
* `npm ci`
* `npm run build:css`
* during development run `npm run watch:css` to watch for changes in the tailwind files and rebuild the css automatically