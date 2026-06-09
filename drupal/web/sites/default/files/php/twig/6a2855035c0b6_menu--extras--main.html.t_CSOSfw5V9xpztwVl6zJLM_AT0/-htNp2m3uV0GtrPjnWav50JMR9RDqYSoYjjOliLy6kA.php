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

/* themes/custom/saintgobanpam/templates/navigation/menu--extras--main/menu--extras--main.html.twig */
class __TwigTemplate_70590b13238a92afca8ed7af677424d4 extends Template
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
        // line 28
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($macros["menus"]->getTemplateForMacro("macro_menu_links", $context, 28, $this->getSourceContext())->macro_menu_links(...[($context["items"] ?? null), ($context["attributes"] ?? null), 0]));
        yield "

";
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["_self", "items", "attributes", "menu_level"]);        yield from [];
    }

    // line 30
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
            // line 31
            yield "\t";
            $macros["menus"] = $this;
            // line 32
            yield "
\t";
            // line 33
            if ((($tmp = ($context["items"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 34
                yield "
\t\t";
                // line 35
                if ((($context["menu_level"] ?? null) == 0)) {
                    // line 36
                    yield "\t\t\t<div";
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["attributes"] ?? null), "addClass", ["menu main-menu-wrapper"], "method", false, false, true, 36), "html", null, true);
                    yield ">
\t\t";
                }
                // line 38
                yield "
\t\t\t";
                // line 39
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(($context["items"] ?? null));
                foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
                    // line 40
                    yield "\t\t\t\t<div";
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "attributes", [], "any", false, false, true, 40), "addClass", [((("menu-item " . $this->extensions['Drupal\saintgobanpamtwigextensions\Utils']->Slugify(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "title", [], "any", false, false, true, 40))) . " level-") . ($context["menu_level"] ?? null))], "method", false, false, true, 40), "html", null, true);
                    yield " data-link=\"";
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->extensions['Drupal\saintgobanpamtwigextensions\Utils']->Slugify(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "title", [], "any", false, false, true, 40)), "html", null, true);
                    yield "\">
\t\t\t\t\t<a href=\"";
                    // line 41
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "url", [], "any", false, false, true, 41), "html", null, true);
                    yield "\" class=\"menu-item-link ";
                    if ((($tmp = $this->extensions['Drupal\saintgobanpamtwigextensions\Utils']->getMenuField($context["item"], "field_icone")) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        yield " has-icon ";
                    }
                    yield " ";
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, Twig\Extension\CoreExtension::join(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "url", [], "any", false, false, true, 41), "getOption", ["attributes"], "method", false, false, true, 41), "class", [], "any", false, false, true, 41), " "), "html", null, true);
                    yield "\">
\t\t\t\t\t\t";
                    // line 42
                    if ((($tmp = $this->extensions['Drupal\saintgobanpamtwigextensions\Utils']->getMenuField($context["item"], "field_icone")) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 43
                        yield "\t\t\t\t\t\t\t";
                        yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(Twig\Extension\CoreExtension::replace($this->extensions['Drupal\saintgobanpamtwigextensions\Utils']->getMenuField($context["item"], "field_icone"), ["
" => ""]));
                        yield "
\t\t\t\t\t\t";
                    }
                    // line 45
                    yield "
\t\t\t\t\t\t<span>";
                    // line 46
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "title", [], "any", false, false, true, 46), "html", null, true);
                    yield "</span>
\t\t\t\t\t</a>

\t\t\t\t\t";
                    // line 49
                    if (((($context["menu_level"] ?? null) == 0) && CoreExtension::getAttribute($this->env, $this->source, $context["item"], "below", [], "any", false, false, true, 49))) {
                        // line 50
                        yield "\t\t\t\t\t\t<div class=\"submenu-panel\">
\t\t\t\t\t\t\t<div class=\"container d-flex align-items-stretch flex-wrap\">
\t\t\t\t\t";
                    }
                    // line 53
                    yield "
\t\t\t\t\t\t\t\t";
                    // line 54
                    if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "below", [], "any", false, false, true, 54)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 55
                        yield "\t\t\t\t\t\t\t\t\t<div class=\"submenu-panel-items flex-fill d-flex align-items-stretch justify-content-start flex-wrap\">
\t\t\t\t\t\t\t\t\t\t";
                        // line 56
                        yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($macros["menus"]->getTemplateForMacro("macro_menu_links", $context, 56, $this->getSourceContext())->macro_menu_links(...[CoreExtension::getAttribute($this->env, $this->source, $context["item"], "below", [], "any", false, false, true, 56), ($context["attributes"] ?? null), (($context["menu_level"] ?? null) + 1)]));
                        yield "
\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t";
                    }
                    // line 59
                    yield "
\t\t\t\t\t";
                    // line 60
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
        return "themes/custom/saintgobanpam/templates/navigation/menu--extras--main/menu--extras--main.html.twig";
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
        return array (  176 => 70,  172 => 68,  170 => 67,  167 => 66,  160 => 64,  155 => 61,  153 => 60,  150 => 59,  144 => 56,  141 => 55,  139 => 54,  136 => 53,  131 => 50,  129 => 49,  123 => 46,  120 => 45,  113 => 43,  111 => 42,  101 => 41,  94 => 40,  90 => 39,  87 => 38,  81 => 36,  79 => 35,  76 => 34,  74 => 33,  71 => 32,  68 => 31,  54 => 30,  45 => 28,  43 => 23,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "themes/custom/saintgobanpam/templates/navigation/menu--extras--main/menu--extras--main.html.twig", "/var/www/html/web/themes/custom/saintgobanpam/templates/navigation/menu--extras--main/menu--extras--main.html.twig");
    }
    
    public function ensureSecurityChecked(): void
    {
        if ($this->sandbox->isSandboxed($this->source)) {
            $this->checkSecurity();
        }
    }
    
    public function checkSecurity()
    {
        static $tags = ["import" => 23, "macro" => 30, "if" => 33, "for" => 39];
        static $filters = ["escape" => 36, "join" => 41, "raw" => 43, "replace" => 43];
        static $functions = ["slugify" => 40, "get_menu_field" => 41];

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
