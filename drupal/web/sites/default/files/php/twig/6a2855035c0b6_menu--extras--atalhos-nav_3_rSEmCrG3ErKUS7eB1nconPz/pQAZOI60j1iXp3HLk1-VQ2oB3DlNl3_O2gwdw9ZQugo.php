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

/* themes/custom/saintgobanpam/templates/navigation/menu--extras--atalhos-navigation/menu--extras--atalhos-navigation.html.twig */
class __TwigTemplate_9f256c4a460ba38fb71a51094fecceea extends Template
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
            yield "\t";
            if ((($tmp = ($context["items"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 34
                yield "\t\t";
                if ((($context["menu_level"] ?? null) == 0)) {
                    // line 35
                    yield "\t\t\t<div";
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["attributes"] ?? null), "addClass", ["menu"], "method", false, false, true, 35), "html", null, true);
                    yield ">
\t\t\t";
                } else {
                    // line 37
                    yield "\t\t\t\t<div class=\"submenu level-";
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["menu_level"] ?? null), "html", null, true);
                    yield "\">
\t\t\t\t\t<div class=\"container\">
\t\t\t\t\t\t<div class=\"submenu-left\">
\t\t\t\t\t\t";
                }
                // line 41
                yield "                            ";
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(($context["items"] ?? null));
                foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
                    // line 42
                    yield "                                <div";
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "attributes", [], "any", false, false, true, 42), "addClass", [("menu-item" . (((($context["menu_level"] ?? null) != 0)) ? ((" level-" . ($context["menu_level"] ?? null))) : ("")))], "method", false, false, true, 42), "html", null, true);
                    yield ">
                                    <a href=\"";
                    // line 43
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "url", [], "any", false, false, true, 43), "html", null, true);
                    yield "\" class=\"menu-item-link ";
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, Twig\Extension\CoreExtension::join(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "url", [], "any", false, false, true, 43), "getOption", ["attributes"], "method", false, false, true, 43), "class", [], "any", false, false, true, 43), " "), "html", null, true);
                    yield "\">
                                        ";
                    // line 44
                    if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "icone", [], "any", false, false, true, 44)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 45
                        yield "                                            ";
                        yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(Twig\Extension\CoreExtension::replace(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "icone", [], "any", false, false, true, 45), ["
" => ""]));
                        yield "
                                        ";
                    }
                    // line 47
                    yield "
                                        <span>";
                    // line 48
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "title", [], "any", false, false, true, 48), "html", null, true);
                    yield "</span>
                                    </a>

                                    ";
                    // line 51
                    if (((CoreExtension::getAttribute($this->env, $this->source, $context["item"], "title", [], "any", false, false, true, 51) == "Aplicações") || (CoreExtension::getAttribute($this->env, $this->source, $context["item"], "title", [], "any", false, false, true, 51) == "Segmentos"))) {
                        // line 52
                        yield "                                        ";
                        if ((($tmp = $this->extensions['Drupal\saintgobanpamtwigextensions\Utils']->getTerms(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "title", [], "any", false, false, true, 52))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                            // line 53
                            yield "                                            <ul class=\"submenu level-";
                            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, (($context["menu_level"] ?? null) + 1), "html", null, true);
                            yield "\">
                                                ";
                            // line 54
                            $context['_parent'] = $context;
                            $context['_seq'] = CoreExtension::ensureTraversable($this->extensions['Drupal\saintgobanpamtwigextensions\Utils']->getTerms(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "title", [], "any", false, false, true, 54)));
                            foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
                                // line 55
                                yield "                                                    <li class=\"menu-item level-";
                                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, (($context["menu_level"] ?? null) + 1), "html", null, true);
                                yield "\">
                                                        <a href=\"";
                                // line 56
                                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "alias", [], "any", false, false, true, 56), "html", null, true);
                                yield "\" class=\"menu-item-link \">
                                                            <span>";
                                // line 57
                                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "name", [], "any", false, false, true, 57), "html", null, true);
                                yield "</span>
                                                        </a>
                                                    </li>
                                                ";
                            }
                            $_parent = $context['_parent'];
                            unset($context['_seq'], $context['_key'], $context['item'], $context['_parent']);
                            $context = array_intersect_key($context, $_parent) + $_parent;
                            // line 61
                            yield "                                            </ul>
                                        ";
                        }
                        // line 63
                        yield "                                    ";
                    } else {
                        // line 64
                        yield "                                        ";
                        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "below", [], "any", false, false, true, 64)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                            // line 65
                            yield "                                            ";
                            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($macros["menus"]->getTemplateForMacro("macro_menu_links", $context, 65, $this->getSourceContext())->macro_menu_links(...[CoreExtension::getAttribute($this->env, $this->source, $context["item"], "below", [], "any", false, false, true, 65), ($context["attributes"] ?? null), (($context["menu_level"] ?? null) + 1)]));
                            yield "
                                        ";
                        }
                        // line 67
                        yield "                                    ";
                    }
                    // line 68
                    yield "                                </div>
                            ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['item'], $context['_parent']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 70
                yield "\t\t\t\t\t\t";
                if ((($context["menu_level"] ?? null) != 0)) {
                    // line 71
                    yield "\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t\t";
                }
                // line 74
                yield "\t\t\t</div>
\t\t";
            }
            // line 76
            yield "\t";
            yield from [];
        })(), false))) ? '' : new Markup($tmp, $this->env->getCharset());
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "themes/custom/saintgobanpam/templates/navigation/menu--extras--atalhos-navigation/menu--extras--atalhos-navigation.html.twig";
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
        return array (  199 => 76,  195 => 74,  190 => 71,  187 => 70,  180 => 68,  177 => 67,  171 => 65,  168 => 64,  165 => 63,  161 => 61,  151 => 57,  147 => 56,  142 => 55,  138 => 54,  133 => 53,  130 => 52,  128 => 51,  122 => 48,  119 => 47,  112 => 45,  110 => 44,  104 => 43,  99 => 42,  94 => 41,  86 => 37,  80 => 35,  77 => 34,  74 => 33,  71 => 32,  57 => 31,  48 => 29,  45 => 24,  43 => 23,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "themes/custom/saintgobanpam/templates/navigation/menu--extras--atalhos-navigation/menu--extras--atalhos-navigation.html.twig", "/var/www/html/web/themes/custom/saintgobanpam/templates/navigation/menu--extras--atalhos-navigation/menu--extras--atalhos-navigation.html.twig");
    }
    
    public function ensureSecurityChecked(): void
    {
        if ($this->sandbox->isSandboxed($this->source)) {
            $this->checkSecurity();
        }
    }
    
    public function checkSecurity()
    {
        static $tags = ["import" => 23, "macro" => 31, "if" => 33, "for" => 41];
        static $filters = ["escape" => 35, "join" => 43, "raw" => 45, "replace" => 45];
        static $functions = ["get_terms" => 52];

        try {
            $this->sandbox->checkSecurity(
                [0 => "import", 1 => "macro", 2 => "if", 3 => "for"],
                [0 => "escape", 1 => "join", 2 => "raw", 3 => "replace"],
                [0 => "get_terms"],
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
