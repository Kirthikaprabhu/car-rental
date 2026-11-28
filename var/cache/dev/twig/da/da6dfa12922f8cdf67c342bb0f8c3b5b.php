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

/* car_card.html.twig */
class __TwigTemplate_0892162e597fb74397ed890baa1f2a83 extends Template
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
        // line 1
        yield "<div class=\"car-card\"><img src=\"";
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["car"] ?? null), "image", [], "any", false, false, false, 1), "html", null, true);
        yield "\" alt=\"";
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["car"] ?? null), "name", [], "any", false, false, false, 1), "html", null, true);
        yield "\" loading=\"lazy\"><div class=\"card-body\"><div class=\"meta\">";
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["car"] ?? null), "type", [], "any", false, false, false, 1), "html", null, true);
        yield " · ";
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["car"] ?? null), "seats", [], "any", false, false, false, 1), "html", null, true);
        yield " seats</div><h3>";
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["car"] ?? null), "name", [], "any", false, false, false, 1), "html", null, true);
        yield "</h3><div class=\"specs\">";
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["car"] ?? null), "fuel", [], "any", false, false, false, 1), "html", null, true);
        yield " · ";
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["car"] ?? null), "transmission", [], "any", false, false, false, 1), "html", null, true);
        yield "</div><div class=\"price\">₹";
        yield (string) $this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, ($context["car"] ?? null), "price", [], "any", false, false, false, 1)), "html", null, true);
        yield " <small>/ day</small></div><a class=\"btn btn-outline\" href=\"";
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("book_car", ["id" => CoreExtension::getAttribute($this->env, $this->source, ($context["car"] ?? null), "id", [], "any", false, false, false, 1)]), "html", null, true);
        yield "\">Book Now</a>";
        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "car_card.html.twig";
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
        return array (  47 => 1,);
    }

    public function getSourceContext(): Source
    {
        return Source::createWithLazyPath("", "car_card.html.twig", $this->getSourcePath(...));
    }
}
