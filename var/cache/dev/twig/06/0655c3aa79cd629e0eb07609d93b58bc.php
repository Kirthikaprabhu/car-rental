<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\MacroNamespace;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Sandbox\SecurityNotAllowedTestError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* home.html.twig */
class __TwigTemplate_37f75fb33c1a9cb1bbe49be49e409539 extends Template
{
    private Source $source;
    /**
     * @var array<string, MacroNamespace>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "home.html.twig"));

        // line 1
        yield "
<!DOCTYPE html>
<html lang=\"en\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>Car Rental</title>
    <link rel=\"stylesheet\" href=\"/styles.css\">
</head>
<body>

<header>
    <h2>DriveNow</h2>
    <nav>
        <a href=\"/\">Home</a>
        <a href=\"/cars\">Cars</a>
        <a href=\"/my-bookings\">My Bookings</a>
    </nav>
</header>

<section class=\"hero\">
    <h1>Find Your Perfect Ride</h1>
    <p>Rent your dream car at affordable prices.</p>
    <a href=\"/cars\" class=\"btn\">Explore Cars</a>
</section>

</body>
</html>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "home.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDefaultEscapeStrategy(): string|false
    {
        return "html";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  47 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("
<!DOCTYPE html>
<html lang=\"en\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>Car Rental</title>
    <link rel=\"stylesheet\" href=\"/styles.css\">
</head>
<body>

<header>
    <h2>DriveNow</h2>
    <nav>
        <a href=\"/\">Home</a>
        <a href=\"/cars\">Cars</a>
        <a href=\"/my-bookings\">My Bookings</a>
    </nav>
</header>

<section class=\"hero\">
    <h1>Find Your Perfect Ride</h1>
    <p>Rent your dream car at affordable prices.</p>
    <a href=\"/cars\" class=\"btn\">Explore Cars</a>
</section>

</body>
</html>
", "home.html.twig", "C:\\car rental\\car-rental\\templates\\home.html.twig");
    }
}
