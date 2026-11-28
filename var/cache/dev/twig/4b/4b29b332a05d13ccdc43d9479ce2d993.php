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
class __TwigTemplate_9d8c74afff941bca07ead43acb9de276 extends Template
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
        $this->parent = $this->load("base.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "Reserve ";
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["car"] ?? null), "name", [], "any", false, false, false, 1), "html", null, true);
        return; yield;
    }

    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "<div class=\"form-wrap\" x-data=\"{daily:";
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["car"] ?? null), "price", [], "any", false, false, false, 1), "html", null, true);
        yield ",start:\x27\x27,end:\x27\x27,days:1,get total(){if(!this.start||!this.end)return this.daily;let d=Math.ceil((new Date(this.end)-new Date(this.start))/86400000);return this.daily*Math.max(1,d)}}\"><div><span class=\"eyebrow\">RESERVATION</span><h1>Book ";
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["car"] ?? null), "name", [], "any", false, false, false, 1), "html", null, true);
        yield "</h1><p>Rental rate: ₹";
        yield (string) $this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, ($context["car"] ?? null), "price", [], "any", false, false, false, 1)), "html", null, true);
        yield " per day</p><div class=\"price-preview\">Estimated total <strong>₹<span x-text=\"total.toLocaleString(\x27en-IN\x27)\"></span></strong></div></div><form method=\"post\" class=\"form-card\"><label>Full name<input name=\"name\" required placeholder=\"Your full name\"></label><label>Phone number<input name=\"phone\" required type=\"tel\" placeholder=\"Phone number\"></label><label>Pickup date<input name=\"pickup\" type=\"date\" required x-model=\"start\"></label><label>Return date<input name=\"return\" type=\"date\" required x-model=\"end\"></label><button class=\"btn full\">Confirm booking</button><p class=\"fineprint\">Demo booking: your reservation is saved in this browser session.</p></form></div>";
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
        return Source::createWithLazyPath("", "book.html.twig", $this->getSourcePath(...));
    }
}
