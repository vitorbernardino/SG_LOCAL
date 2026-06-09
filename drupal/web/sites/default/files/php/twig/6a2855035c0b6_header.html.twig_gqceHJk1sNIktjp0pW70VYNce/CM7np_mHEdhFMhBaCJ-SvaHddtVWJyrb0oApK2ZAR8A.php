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

/* themes/custom/saintgobanpam/templates/components/header/header.html.twig */
class __TwigTemplate_f194b391a000b5a5779437c82c012fa7 extends Template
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
        yield "<header class=\"header d-flex flex-column\">
\t";
        // line 2
        if ((($tmp = ($context["topbar"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 3
            yield "        ";
            yield from $this->load((($context["directory"] ?? null) . "/templates/partials/topbar/topbar.html.twig"), 3)->unwrap()->yield(CoreExtension::merge($context, ["topbar" =>             // line 4
($context["topbar"] ?? null)]));
            // line 6
            yield "\t";
        }
        // line 7
        yield "
\t";
        // line 8
        if ((($tmp = ($context["header_top"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 9
            yield "\t\t<div class=\"header-top col-12\">
\t\t\t<div class=\"container d-flex align-items-center justify-content-end flex-wrap\">
\t\t\t\t";
            // line 11
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["header_top"] ?? null), "html", null, true);
            yield "

\t\t\t\t<button class=\"hamburger hamburger--collapse p-0 me-0 mt-0 mb-0 d-flex align-items-center justify-content-center d-xl-none\" type=\"button\">
\t\t\t\t\t<span class=\"hamburger-box\">
\t\t\t\t\t\t<span class=\"hamburger-inner\"></span>
\t\t\t\t\t</span>
\t\t\t\t</button>
\t\t\t</div>
\t\t</div>
\t";
        }
        // line 21
        yield "
\t";
        // line 22
        if ((($tmp = ($context["header_main_navigation"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 23
            yield "\t\t<nav class=\"header-main-navigation col-12 d-none d-xl-block\">
\t\t\t<div class=\"container\">
\t\t\t\t";
            // line 25
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["header_main_navigation"] ?? null), "html", null, true);
            yield "
\t\t\t</div>
\t\t</nav>
\t";
        }
        // line 29
        yield "
\t";
        // line 30
        if ((($tmp = ($context["header_bottom"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 31
            yield "\t\t<div class=\"header-bottom d-flex d-xl-none flex-column col-12\" tabindex=\"-1\">
\t\t\t<div class=\"container-fluid\">
\t\t\t\t";
            // line 33
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["header_bottom"] ?? null), "html", null, true);
            yield "
\t\t\t</div>
\t\t</div>
\t";
        }
        // line 37
        yield "</header>
";
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["topbar", "directory", "header_top", "header_main_navigation", "header_bottom"]);        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "themes/custom/saintgobanpam/templates/components/header/header.html.twig";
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
        return array (  109 => 37,  102 => 33,  98 => 31,  96 => 30,  93 => 29,  86 => 25,  82 => 23,  80 => 22,  77 => 21,  64 => 11,  60 => 9,  58 => 8,  55 => 7,  52 => 6,  50 => 4,  48 => 3,  46 => 2,  43 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "themes/custom/saintgobanpam/templates/components/header/header.html.twig", "/var/www/html/web/themes/custom/saintgobanpam/templates/components/header/header.html.twig");
    }
    
    public function ensureSecurityChecked(): void
    {
        if ($this->sandbox->isSandboxed($this->source)) {
            $this->checkSecurity();
        }
    }
    
    public function checkSecurity()
    {
        static $tags = ["if" => 2, "include" => 3];
        static $filters = ["escape" => 11];
        static $functions = [];

        try {
            $this->sandbox->checkSecurity(
                [0 => "if", 1 => "include"],
                [0 => "escape"],
                [],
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
