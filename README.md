# Online Student Registration Form


## Features

- Student registration form with eight input fields.
- HTML required-field and email validation.
- Ten-digit phone number validation using JavaScript and jQuery.
- Numeric-only phone input.
- PHP form processing using the POST method.
- HTML escaping of submitted values before displaying them.
- Registration confirmation page showing submitted details.
- Reset and back-to-registration options.
- Styled form and results page using CSS.

Submitted information is displayed in the response; the application does not store it in a database.

## Technologies Used

- HTML5
- CSS3
- JavaScript
- jQuery 3.7.1
- PHP 8.3
- Docker
- Render (cloud hosting)

## Project Structure

```text
student-registration/
├── index.html
├── style.css
├── script.js
├── process.php
├── Dockerfile
└── README.md
```

## Run Locally

### Using PHP

1. Install PHP and ensure the `php` command is available.
2. Open the project folder in Visual Studio Code.
3. Open a terminal in the project folder and run:

   ```bash
   php -S localhost:8000
   ```

4. Open http://localhost:8000/ in a browser.
5. Fill in the registration form and click **Register Now**.

An internet connection is required to load jQuery from its CDN.

### Using Docker

```bash
docker build -t student-registration .
docker run --rm -p 10000:10000 student-registration
```

Open http://localhost:10000/ in a browser.

## Deploy on Render

1. Upload the complete project, including the Dockerfile, to a GitHub repository.
2. Sign in to Render and create a new Web Service.
3. Connect the project's GitHub repository.
4. Select Docker as the runtime and choose the appropriate branch.
5. Create and deploy the web service.
6. Open the live URL provided by Render.
7. Test the registration form and its PHP confirmation page.

The Dockerfile starts PHP's built-in web server on the port assigned by Render. This setup is suitable for an educational demonstration.

## Project Objective

To demonstrate client-side form validation, server-side processing with PHP, formatted display of submitted data, and deployment of a dynamic web application on a cloud platform.
