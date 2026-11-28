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

/* book.html.twig */
class __TwigTemplate_bbf09785e646e13e0d7a40f53eabcc76 extends Template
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

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return $this->parent ??= $this->load("base.html.twig", 1);
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "book.html.twig"));

        $this->parent = $this->load("base.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield "Reserve ";
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["car"]) || array_key_exists("car", $context) ? $context["car"] : (function () { throw new RuntimeError('Variable "car" does not exist.', 1, $this->source); })()), "name", [], "any", false, false, false, 1), "html", null, true);
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        yield "<div class=\"form-wrap\" x-data=\"{daily:";
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["car"]) || array_key_exists("car", $context) ? $context["car"] : (function () { throw new RuntimeError('Variable "car" does not exist.', 1, $this->source); })()), "price", [], "any", false, false, false, 1), "html", null, true);
        yield ",start:\x27\x27,end:\x27\x27,days:1,get total(){if(!this.start||!this.end)return this.daily;let d=Math.ceil((new Date(this.end)-new Date(this.start))/86400000);return this.daily*Math.max(1,d)}}\"><div><span class=\"eyebrow\">RESERVATION</span><h1>Book ";
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["car"]) || array_key_exists("car", $context) ? $context["car"] : (function () { throw new RuntimeError('Variable "car" does not exist.', 1, $this->source); })()), "name", [], "any", false, false, false, 1), "html", null, true);
        yield "</h1><p>Rental rate: ₹";
        yield (string) $this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, (isset($context["car"]) || array_key_exists("car", $context) ? $context["car"] : (function () { throw new RuntimeError('Variable "car" does not exist.', 1, $this->source); })()), "price", [], "any", false, false, false, 1)), "html", null, true);
        yield " per day</p><div class=\"price-preview\">Estimated total <strong>₹<span x-text=\"total.toLocaleString(\x27en-IN\x27)\"></span></strong></div></div><form method=\"post\" class=\"form-card\"><label>Full name<input name=\"name\" required placeholder=\"Your full name\"></label><label>Phone number<input name=\"phone\" required type=\"tel\" placeholder=\"Phone number\"></label><label>Pickup date<input name=\"pickup\" type=\"date\" required x-model=\"start\"></label><label>Return date<input name=\"return\" type=\"date\" required x-model=\"end\"></label><button class=\"btn full\">Confirm booking</button><p class=\"fineprint\">Demo booking: your reservation is saved in this browser session.</p></form></div>";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "book.html.twig";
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
        return array (  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}{% block title %}Reserve {{ car.name }}{% endblock %}{% block body %}<div class=\"form-wrap\" x-data=\"{daily:{{ car.price }},start:\x27\x27,end:\x27\x27,days:1,get total(){if(!this.start||!this.end)return this.daily;let d=Math.ceil((new Date(this.end)-new Date(this.start))/86400000);return this.daily*Math.max(1,d)}}\"><div><span class=\"eyebrow\">RESERVATION</span><h1>Book {{ car.name }}</h1><p>Rental rate: ₹{{ car.price|number_format }} per day</p><div class=\"price-preview\">Estimated total <strong>₹<span x-text=\"total.toLocaleString(\x27en-IN\x27)\"></span></strong></div></div><form method=\"post\" class=\"form-card\"><label>Full name<input name=\"name\" required placeholder=\"Your full name\"></label><label>Phone number<input name=\"phone\" required type=\"tel\" placeholder=\"Phone number\"></label><label>Pickup date<input name=\"pickup\" type=\"date\" required x-model=\"start\"></label><label>Return date<input name=\"return\" type=\"date\" required x-model=\"end\"></label><button class=\"btn full\">Confirm booking</button><p class=\"fineprint\">Demo booking: your reservation is saved in this browser session.</p></form></div>{% endblock %}
", "book.html.twig", "C:\\car rental\\car-rental\\templates\\book.html.twig");
    }
}
