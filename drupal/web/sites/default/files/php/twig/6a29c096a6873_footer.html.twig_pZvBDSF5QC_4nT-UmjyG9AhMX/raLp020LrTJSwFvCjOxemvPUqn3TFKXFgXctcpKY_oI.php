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

/* themes/custom/saintgobanpam/templates/components/footer/footer.html.twig */
class __TwigTemplate_b6187a790e9b776ddb48108b638a824a extends Template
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
        // line 1
        yield "<footer class=\"footer\">
    ";
        // line 2
        if ((($tmp = ($context["newsletter"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 3
            yield "        ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["newsletter"] ?? null), "html", null, true);
            yield "
    ";
        }
        // line 5
        yield "
    ";
        // line 6
        if ((((($context["footer_col_1"] ?? null) || ($context["footer_col_2"] ?? null)) || ($context["footer_col_3"] ?? null)) || ($context["footer_col_4"] ?? null))) {
            // line 7
            yield "        <div class=\"footer-top overflow-hidden\">
            <div class=\"container d-flex flex-wrap flex-column flex-xl-row\">
                ";
            // line 9
            if ((($tmp = ($context["footer_col_1"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 10
                yield "                    <div class=\"d-flex flex-row flex-wrap flex-xl-column col-auto  col-xl-2 footer_col_1\">
                        ";
                // line 11
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["footer_col_1"] ?? null), "html", null, true);
                yield "
                    </div>
                ";
            }
            // line 14
            yield "
                ";
            // line 15
            if ((($tmp = ($context["footer_col_2"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 16
                yield "                    <div class=\"d-none d-xl-flex flex-fill flex-column footer_col_2\">
                        ";
                // line 17
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["footer_col_2"] ?? null), "html", null, true);
                yield "
                    </div>
                ";
            }
            // line 20
            yield "
                ";
            // line 21
            if ((($tmp = ($context["footer_col_3"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 22
                yield "                    <div class=\"d-flex flex-column footer_col_3\">
                        ";
                // line 23
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["footer_col_3"] ?? null), "html", null, true);
                yield "
                    </div>
                ";
            }
            // line 26
            yield "
                ";
            // line 27
            if ((($tmp = ($context["footer_col_4"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 28
                yield "                    <div class=\"d-flex flex-column col-auto  col-xl-2 footer_col_4\">
                        ";
                // line 29
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["footer_col_4"] ?? null), "html", null, true);
                yield "
                    </div>
                ";
            }
            // line 32
            yield "            </div>
        </div>
    ";
        }
        // line 35
        yield "
    ";
        // line 36
        if ((($tmp = ($context["footer_bottom"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 37
            yield "        <div";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["attributes"] ?? null), "addClass", ["d-block footer-bottom"], "method", false, false, true, 37), "html", null, true);
            yield ">
            <div class=\"container d-flex flex-column flex-xl-row flex-wrap align-items-center justify-content-between\">
                ";
            // line 39
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, Drupal\twig_tweak\TwigTweakExtension::drupalRegion("footer_bottom"), "html", null, true);
            yield "
            </div>
        </div>
    ";
        }
        // line 43
        yield "</footer>
";
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["newsletter", "footer_col_1", "footer_col_2", "footer_col_3", "footer_col_4", "footer_bottom", "attributes"]);        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "themes/custom/saintgobanpam/templates/components/footer/footer.html.twig";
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
        return array (  139 => 43,  132 => 39,  126 => 37,  124 => 36,  121 => 35,  116 => 32,  110 => 29,  107 => 28,  105 => 27,  102 => 26,  96 => 23,  93 => 22,  91 => 21,  88 => 20,  82 => 17,  79 => 16,  77 => 15,  74 => 14,  68 => 11,  65 => 10,  63 => 9,  59 => 7,  57 => 6,  54 => 5,  48 => 3,  46 => 2,  43 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "themes/custom/saintgobanpam/templates/components/footer/footer.html.twig", "/var/www/html/web/themes/custom/saintgobanpam/templates/components/footer/footer.html.twig");
    }
    
    public function ensureSecurityChecked(): void
    {
        if ($this->sandbox->isSandboxed($this->source)) {
            $this->checkSecurity();
        }
    }
    
    public function checkSecurity()
    {
        static $tags = ["if" => 2];
        static $filters = ["escape" => 3];
        static $functions = ["drupal_region" => 39];

        try {
            $this->sandbox->checkSecurity(
                [0 => "if"],
                [0 => "escape"],
                [0 => "drupal_region"],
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
