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

/* detail.html.twig */
class __TwigTemplate_7cc4c5f4ac79840a50c2acd5cbf9b433 extends Template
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
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["car"] ?? null), "name", [], "any", false, false, false, 1), "html", null, true);
        yield " | RoadReady";
        return; yield;
    }

    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "<div class=\"detail\"><img class=\"detail-img\" src=\"";
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["car"] ?? null), "image", [], "any", false, false, false, 1), "html", null, true);
        yield "\" alt=\"";
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["car"] ?? null), "name", [], "any", false, false, false, 1), "html", null, true);
        yield "\"><div class=\"detail-content\"><span class=\"eyebrow\">";
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["car"] ?? null), "type", [], "any", false, false, false, 1), "html", null, true);
        yield "</span><h1>";
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["car"] ?? null), "name", [], "any", false, false, false, 1), "html", null, true);
        yield "</h1><p>";
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["car"] ?? null), "description", [], "any", false, false, false, 1), "html", null, true);
        yield "</p><div class=\"spec-grid\"><div><small>Seats</small><b>";
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["car"] ?? null), "seats", [], "any", false, false, false, 1), "html", null, true);
        yield "</b></div><div><small>Fuel</small><b>";
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["car"] ?? null), "fuel", [], "any", false, false, false, 1), "html", null, true);
        yield "</b></div><div><small>Transmission</small><b>";
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["car"] ?? null), "transmission", [], "any", false, false, false, 1), "html", null, true);
        yield "</b></div></div><h2>₹";
        yield (string) $this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, ($context["car"] ?? null), "price", [], "any", false, false, false, 1)), "html", null, true);
        yield " <small>/ day</small></h2><a class=\"btn\" href=\"";
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("book", ["id" => CoreExtension::getAttribute($this->env, $this->source, ($context["car"] ?? null), "id", [], "any", false, false, false, 1)]), "html", null, true);
        yield "\">Book this car</a></div></div>";
        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "detail.html.twig";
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
        return Source::createWithLazyPath("", "detail.html.twig", $this->getSourcePath(...));
    }
}
