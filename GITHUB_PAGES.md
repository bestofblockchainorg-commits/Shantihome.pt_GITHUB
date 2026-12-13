# GitHub Pages

The GitHub Pages artifact is generated as static HTML, CSS, JavaScript, and media files. It does not contain PHP source or the `yoga_app` backend.

The build renders public, standalone root PHP page templates with PHP CLI during GitHub Actions, then uploads only the generated `dist/` directory. This is a build-time compatibility step; GitHub Pages serves the result as static files. The `yoga_app/` administration/API application is intentionally excluded because it requires a server.

To enable publication, set the repository's Pages source to **GitHub Actions**. Pull requests build the artifact without deploying it; pushes to `main` and manual workflow runs deploy it.

Newsletter subscription on the static site opens a prefilled email request because Pages cannot process the former server-side POST.
