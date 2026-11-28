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

/* cars.html.twig */
class __TwigTemplate_099dc1cdf9cf31c95ce0b9719d6474a7 extends Template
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
        yield "Browse Cars | RoadReady";
        return; yield;
    }

    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "<div class=\"section-head\"><div><span class=\"eyebrow\">FLEET</span><h1>Choose your ride</h1><p>Browse our vehicles and find a match for your trip.</p></div></div><form class=\"filters\" method=\"get\"><input name=\"q\" value=\"";
        yield (string) $this->escaper->escape(($context["q"] ?? null), "html", null, true);
        yield "\" placeholder=\"Search cars...\"><select name=\"type\"><option value=\"\">All types</option>";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(["SUV", "Sedan", "Hatchback", "MPV"]);
        foreach ($context['_seq'] as $context["_key"] => $context["t"]) {
            yield "<option value=\"";
            yield (string) $this->escaper->escape($context["t"], "html", null, true);
            yield "\" ";
            if ((($context["type"] ?? null) == $context["t"])) {
                yield "selected";
            }
            yield ">";
            yield (string) $this->escaper->escape($context["t"], "html", null, true);
            yield "</option>";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['t'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        yield "</select><button class=\"btn\">Filter</button></form>";
        if ((($tmp = ($context["cars"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "<div class=\"grid\">";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["cars"] ?? null));
            $context['loop'] = [
              'parent' => $context['_parent'],
              'index0' => 0,
              'index'  => 1,
              'first'  => true,
            ];
            if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
                $length = count($context['_seq']);
                $context['loop']['revindex0'] = $length - 1;
                $context['loop']['revindex'] = $length;
                $context['loop']['length'] = $length;
                $context['loop']['last'] = 1 === $length;
            }
            foreach ($context['_seq'] as $context["_key"] => $context["car"]) {
                yield from $this->load("car_card.html.twig", 1)->unwrap()->yield(CoreExtension::merge($context, ["car" => $context["car"]]));
                ++$context['loop']['index0'];
                ++$context['loop']['index'];
                $context['loop']['first'] = false;
                if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                    --$context['loop']['revindex0'];
                    --$context['loop']['revindex'];
                    $context['loop']['last'] = 0 === $context['loop']['revindex0'];
                }
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['car'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
            yield "</div>";
        } else {
            yield "<div class=\"empty\">No cars match your search. Try a different filter.</div>";
        }
        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "cars.html.twig";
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
        return Source::createWithLazyPath("", "cars.html.twig", $this->getSourcePath(...));
    }
}
