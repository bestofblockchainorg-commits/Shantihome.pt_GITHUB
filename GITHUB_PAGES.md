/opt/homebrew/Library/Homebrew/cmd/shellenv.sh: line 27: /bin/ps: Operation not permitted
# GitHub Pages

All website pages are static HTML in the repository root. The GitHub Actions workflow runs `scripts/prepare-pages.mjs` to copy those pages and only their referenced local assets into `dist/`, then deploys that directory.

This repository no longer contains PHP source or the `yoga_app/` administration backend. GitHub Pages serves HTML, CSS, JavaScript, and media files; it cannot run server-side login, API, database, upload, or email handlers.

Pull requests prepare the artifact without deploying. Pushes to `main` and manual workflow runs deploy the site.
