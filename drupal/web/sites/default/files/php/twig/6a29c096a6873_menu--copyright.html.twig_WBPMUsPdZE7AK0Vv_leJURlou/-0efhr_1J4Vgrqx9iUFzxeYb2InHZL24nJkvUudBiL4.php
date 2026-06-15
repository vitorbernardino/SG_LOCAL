<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* themes/custom/saintgobanpam/templates/navigation/menu--copyright.html.twig */
class __TwigTemplate_716f3ba6db5d9bb75b5809b684c1bf1f extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
        $this->sandbox = $this->extensions[SandboxExtension::class];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 23
        $macros["menus"] = $this->macros["menus"] = $this;
        // line 24
        yield "
";
        // line 29
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($macros["menus"]->getTemplateForMacro("macro_menu_links", $context, 29, $this->getSourceContext())->macro_menu_links(...[($context["items"] ?? null), ($context["attributes"] ?? null), 0]));
        yield "

";
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["_self", "items", "attributes", "menu_level"]);        yield from [];
    }

    // line 31
    public function macro_menu_links($items = null, $attributes = null, $menu_level = null, ...$varargs): string|Markup
    {
        $macros = $this->macros;
        $context = [
            "items" => $items,
            "attributes" => $attributes,
            "menu_level" => $menu_level,
            "varargs" => $varargs,
        ] + $this->env->getGlobals();

        $blocks = [];

        return ('' === $tmp = implode('', iterator_to_array((function () use (&$context, $macros, $blocks) {
            // line 32
            yield "\t";
            $macros["menus"] = $this;
            // line 33
            yield "
\t";
            // line 34
            if ((($tmp = ($context["items"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 35
                yield "
\t\t";
                // line 36
                if ((($context["menu_level"] ?? null) == 0)) {
                    // line 37
                    yield "\t\t\t<div";
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["attributes"] ?? null), "addClass", ["menu main-menu-wrapper"], "method", false, false, true, 37), "html", null, true);
                    yield ">
\t\t";
                }
                // line 39
                yield "
\t\t\t";
                // line 40
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(($context["items"] ?? null));
                foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
                    // line 41
                    yield "\t\t\t\t<div";
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "attributes", [], "any", false, false, true, 41), "addClass", [((("main-menu-wrapper-item " . $this->extensions['Drupal\saintgobanpamtwigextensions\Utils']->Slugify(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "title", [], "any", false, false, true, 41))) . " level-") . ($context["menu_level"] ?? null))], "method", false, false, true, 41), "html", null, true);
                    yield " data-link=\"";
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->extensions['Drupal\saintgobanpamtwigextensions\Utils']->Slugify(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "title", [], "any", false, false, true, 41)), "html", null, true);
                    yield "\">
\t\t\t\t\t<a href=\"";
                    // line 42
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "url", [], "any", false, false, true, 42), "html", null, true);
                    yield "\" class=\"main-menu-wrapper-item-link ";
                    if ((($tmp = $this->extensions['Drupal\saintgobanpamtwigextensions\Utils']->getMenuField($context["item"], "field_icone")) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        yield " has-icon ";
                    }
                    yield " ";
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, Twig\Extension\CoreExtension::join(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "url", [], "any", false, false, true, 42), "getOption", ["attributes"], "method", false, false, true, 42), "class", [], "any", false, false, true, 42), " "), "html", null, true);
                    yield "\">
\t\t\t\t\t\t";
                    // line 43
                    if ((($tmp = $this->extensions['Drupal\saintgobanpamtwigextensions\Utils']->getMenuField($context["item"], "field_icone")) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 44
                        yield "\t\t\t\t\t\t\t";
                        yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(Twig\Extension\CoreExtension::replace($this->extensions['Drupal\saintgobanpamtwigextensions\Utils']->getMenuField($context["item"], "field_icone"), ["
" => ""]));
                        yield "
\t\t\t\t\t\t";
                    }
                    // line 46
                    yield "
\t\t\t\t\t\t<span>";
                    // line 47
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "title", [], "any", false, false, true, 47), "html", null, true);
                    yield "</span>
\t\t\t\t\t</a>

\t\t\t\t\t";
                    // line 50
                    if (((($context["menu_level"] ?? null) == 0) && CoreExtension::getAttribute($this->env, $this->source, $context["item"], "below", [], "any", false, false, true, 50))) {
                        // line 51
                        yield "\t\t\t\t\t\t<div class=\"submenu-panel\">
\t\t\t\t\t\t\t<div class=\"container d-flex align-items-stretch flex-wrap\">
\t\t\t\t\t";
                    }
                    // line 54
                    yield "
\t\t\t\t\t\t\t\t";
                    // line 55
                    if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "below", [], "any", false, false, true, 55)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 56
                        yield "\t\t\t\t\t\t\t\t\t<div class=\"submenu-panel-items flex-fill d-flex align-items-stretch justify-content-start flex-wrap\">
\t\t\t\t\t\t\t\t\t\t";
                        // line 57
                        yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($macros["menus"]->getTemplateForMacro("macro_menu_links", $context, 57, $this->getSourceContext())->macro_menu_links(...[CoreExtension::getAttribute($this->env, $this->source, $context["item"], "below", [], "any", false, false, true, 57), ($context["attributes"] ?? null), (($context["menu_level"] ?? null) + 1)]));
                        yield "
\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t";
                    }
                    // line 60
                    yield "\t\t\t\t\t";
                    if (((($context["menu_level"] ?? null) == 0) && CoreExtension::getAttribute($this->env, $this->source, $context["item"], "below", [], "any", false, false, true, 60))) {
                        // line 61
                        yield "\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t";
                    }
                    // line 64
                    yield "\t\t\t\t</div>
\t\t\t";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['item'], $context['_parent']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 66
                yield "
\t\t";
                // line 67
                if ((($context["menu_level"] ?? null) == 0)) {
                    // line 68
                    yield "\t\t\t</div>
\t\t";
                }
                // line 70
                yield "\t";
            }
            yield from [];
        })(), false))) ? '' : new Markup($tmp, $this->env->getCharset());
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "themes/custom/saintgobanpam/templates/navigation/menu--copyright.html.twig";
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
    public function getDebugInfo(): array
    {
        return array (  177 => 70,  173 => 68,  171 => 67,  168 => 66,  161 => 64,  156 => 61,  153 => 60,  147 => 57,  144 => 56,  142 => 55,  139 => 54,  134 => 51,  132 => 50,  126 => 47,  123 => 46,  116 => 44,  114 => 43,  104 => 42,  97 => 41,  93 => 40,  90 => 39,  84 => 37,  82 => 36,  79 => 35,  77 => 34,  74 => 33,  71 => 32,  57 => 31,  48 => 29,  45 => 24,  43 => 23,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "themes/custom/saintgobanpam/templates/navigation/menu--copyright.html.twig", "/var/www/html/web/themes/custom/saintgobanpam/templates/navigation/menu--copyright.html.twig");
    }
    
    public function ensureSecurityChecked(): void
    {
        if ($this->sandbox->isSandboxed($this->source)) {
            $this->checkSecurity();
        }
    }
    
    public function checkSecurity()
    {
        static $tags = ["import" => 23, "macro" => 31, "if" => 34, "for" => 40];
        static $filters = ["escape" => 37, "join" => 42, "raw" => 44, "replace" => 44];
        static $functions = ["slugify" => 41, "get_menu_field" => 42];

        try {
            $this->sandbox->checkSecurity(
                [0 => "import", 1 => "macro", 2 => "if", 3 => "for"],
                [0 => "escape", 1 => "join", 2 => "raw", 3 => "replace"],
                [0 => "slugify", 1 => "get_menu_field"],
                $this->source
            );
        } catch (SecurityError $e) {
            $e->setSourceContext($this->source);

            if ($e instanceof SecurityNotAllowedTagError && isset($tags[$e->getTagName()])) {
                $e->setTemplateLine($tags[$e->getTagName()]);
            } elseif ($e instanceof SecurityNotAllowedFilterError && isset($filters[$e->getFilterName()])) {
                $e->setTemplateLine($filters[$e->getFilterName()]);
            } elseif ($e instanceof SecurityNotAllowedFunctionError && isset($functions[$e->getFunctionName()])) {
                $e->setTemplateLine($functions[$e->getFunctionName()]);
            }

            throw $e;
        }

    }
}
