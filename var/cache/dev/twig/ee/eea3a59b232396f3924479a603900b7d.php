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

/* bookings.html.twig */
class __TwigTemplate_ece39eeb3ca463d116f127a7debf1383 extends Template
{
    private Source $source;
    /**
     * @var array<string, MacroNamespace>
     */
    private array $macros = [];
    private \Twig\Runtime\EscaperRuntime $escaper;

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->escaper = $env->getRuntime('Twig\Runtime\EscaperRuntime');

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "bookings.html.twig"));

        // line 1
        yield "
<!DOCTYPE html>
<html lang=\"en\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>My Bookings | RoadReady</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #222;
        }
        header {
            background: #142b45;
            color: white;
            padding: 22px 8%;
        }
        .container {
            max-width: 900px;
            margin: 40px auto;
            padding: 20px;
        }
        .booking {
            background: white;
            padding: 25px;
            margin-bottom: 20px;
            border-radius: 12px;
            box-shadow: 0 3px 12px #0001;
        }
        .success {
            color: #16834a;
            font-weight: bold;
        }
        .button {
            display: inline-block;
            background: #142b45;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 6px;
        }
    </style>
</head>
<body>

<header>
    <h2>RoadReady - My Bookings</h2>
</header>

<div class=\"container\">
    <h1>My Bookings</h1>

    ";
        // line 55
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 55, $this->source); })()), "flashes", ["success"], "method", false, false, false, 55));
        foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
            // line 56
            yield "        <p class=\"success\">";
            yield (string) $this->escaper->escape($context["message"], "html", null, true);
            yield "</p>
    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['message'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 58
        yield "
    ";
        // line 59
        if (Twig\Extension\CoreExtension::testEmpty((isset($context["bookings"]) || array_key_exists("bookings", $context) ? $context["bookings"] : (function () { throw new RuntimeError('Variable "bookings" does not exist.', 59, $this->source); })()))) {
            // line 60
            yield "        <div class=\"booking\">
            <h3>No bookings yet</h3>
            <p>You haven\x27t booked any cars.</p>
            <a class=\"button\" href=\"";
            // line 63
            yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("car_list");
            yield "\">Browse Cars</a>
        </div>
    ";
        } else {
            // line 66
            yield "        ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["bookings"]) || array_key_exists("bookings", $context) ? $context["bookings"] : (function () { throw new RuntimeError('Variable "bookings" does not exist.', 66, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["booking"]) {
                // line 67
                yield "            <div class=\"booking\">
                <h2>";
                // line 68
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["booking"], "car", [], "any", false, false, false, 68), "name", [], "any", false, false, false, 68), "html", null, true);
                yield "</h2>
                <p><strong>Customer:</strong> ";
                // line 69
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["booking"], "name", [], "any", false, false, false, 69), "html", null, true);
                yield "</p>
                <p><strong>Phone:</strong> ";
                // line 70
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["booking"], "phone", [], "any", false, false, false, 70), "html", null, true);
                yield "</p>
                <p><strong>Pickup:</strong> ";
                // line 71
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["booking"], "pickup", [], "any", false, false, false, 71), "html", null, true);
                yield "</p>
                <p><strong>Return:</strong> ";
                // line 72
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["booking"], "return", [], "any", false, false, false, 72), "html", null, true);
                yield "</p>
                <p><strong>Days:</strong> ";
                // line 73
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["booking"], "days", [], "any", false, false, false, 73), "html", null, true);
                yield "</p>
                <h3>Total: ₹";
                // line 74
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["booking"], "total", [], "any", false, false, false, 74), "html", null, true);
                yield "</h3>
                <p class=\"success\">Booking Confirmed!</p>
            </div>
        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['booking'], $context['_parent']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
            // line 78
            yield "    ";
        }
        // line 79
        yield "
    <a class=\"button\" href=\"";
        // line 80
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("car_list");
        yield "\">Back to Cars</a>
</div>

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
        return "bookings.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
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
        return array (  185 => 80,  182 => 79,  179 => 78,  168 => 74,  164 => 73,  160 => 72,  156 => 71,  152 => 70,  148 => 69,  144 => 68,  141 => 67,  136 => 66,  130 => 63,  125 => 60,  123 => 59,  120 => 58,  110 => 56,  106 => 55,  50 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("
<!DOCTYPE html>
<html lang=\"en\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>My Bookings | RoadReady</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #222;
        }
        header {
            background: #142b45;
            color: white;
            padding: 22px 8%;
        }
        .container {
            max-width: 900px;
            margin: 40px auto;
            padding: 20px;
        }
        .booking {
            background: white;
            padding: 25px;
            margin-bottom: 20px;
            border-radius: 12px;
            box-shadow: 0 3px 12px #0001;
        }
        .success {
            color: #16834a;
            font-weight: bold;
        }
        .button {
            display: inline-block;
            background: #142b45;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 6px;
        }
    </style>
</head>
<body>

<header>
    <h2>RoadReady - My Bookings</h2>
</header>

<div class=\"container\">
    <h1>My Bookings</h1>

    {% for message in app.flashes(\x27success\x27) %}
        <p class=\"success\">{{ message }}</p>
    {% endfor %}

    {% if bookings is empty %}
        <div class=\"booking\">
            <h3>No bookings yet</h3>
            <p>You haven\x27t booked any cars.</p>
            <a class=\"button\" href=\"{{ path(\x27car_list\x27) }}\">Browse Cars</a>
        </div>
    {% else %}
        {% for booking in bookings %}
            <div class=\"booking\">
                <h2>{{ booking.car.name }}</h2>
                <p><strong>Customer:</strong> {{ booking.name }}</p>
                <p><strong>Phone:</strong> {{ booking.phone }}</p>
                <p><strong>Pickup:</strong> {{ booking.pickup }}</p>
                <p><strong>Return:</strong> {{ booking.return }}</p>
                <p><strong>Days:</strong> {{ booking.days }}</p>
                <h3>Total: ₹{{ booking.total }}</h3>
                <p class=\"success\">Booking Confirmed!</p>
            </div>
        {% endfor %}
    {% endif %}

    <a class=\"button\" href=\"{{ path(\x27car_list\x27) }}\">Back to Cars</a>
</div>

</body>
</html>
", "bookings.html.twig", "C:\\car rental\\car-rental\\templates\\bookings.html.twig");
    }
}
