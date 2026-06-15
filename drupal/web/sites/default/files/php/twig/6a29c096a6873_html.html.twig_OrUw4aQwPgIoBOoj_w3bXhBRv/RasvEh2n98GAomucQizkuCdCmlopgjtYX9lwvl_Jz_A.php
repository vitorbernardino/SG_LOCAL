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

/* themes/custom/saintgobanpam/templates/layout/html.html.twig */
class __TwigTemplate_68a5d728b5cbd6d4e4e910be7b6a0420 extends Template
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
            'content' => [$this, 'block_content'],
        ];
        $this->sandbox = $this->extensions[SandboxExtension::class];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 28
        $context["body_classes"] = [((        // line 29
($context["node_type"] ?? null) . "--") . ($context["alias"] ?? null)), (((($tmp =         // line 30
($context["is_front"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("home") : ("")), CoreExtension::getAttribute($this->env, $this->source, "page-", "node_id", [], "any", false, false, true, 31), (((($tmp =         // line 32
($context["logged_in"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("user-logged-in") : ("")), (((($tmp =  !        // line 33
($context["root_path"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("path-frontpage") : (("path-" . \Drupal\Component\Utility\Html::getClass(($context["root_path"] ?? null))))), (((($tmp =         // line 34
($context["node_type"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (("node--type-" . \Drupal\Component\Utility\Html::getClass(($context["node_type"] ?? null)))) : ("")), (((($tmp =         // line 35
($context["db_offline"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("db-offline") : (""))];
        // line 38
        yield "<!DOCTYPE html>
<html";
        // line 39
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["html_attributes"] ?? null), "setAttribute", ["lang", "pt-br"], "method", false, false, true, 39), "html", null, true);
        yield ">
  <head>
    <head-placeholder token=\"";
        // line 41
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(($context["placeholder_token"] ?? null));
        yield "\">
    <title>";
        // line 42
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->safeJoin($this->env, ($context["head_title"] ?? null), " | "));
        yield "</title>
    <meta name=\"title\" content=\"";
        // line 43
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->safeJoin($this->env, ($context["head_title"] ?? null), " | "));
        yield "\" />
    <meta name=\"description\" content=\"";
        // line 44
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["descricao"] ?? null), "html", null, true);
        yield "\" />
    <meta property=\"og:locale\" content=\"pt_BR\" />
    <meta property=\"og:type\" content=\"website\" />
    <meta property=\"og:url\" content=\"";
        // line 47
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getUrl("<front>"));
        yield "\" />
    <meta property=\"og:title\" content=\"";
        // line 48
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->safeJoin($this->env, ($context["head_title"] ?? null), " | "));
        yield "\" />
    <meta property=\"og:description\" content=\"";
        // line 49
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["descricao"] ?? null), "html", null, true);
        yield "\" />
    <meta property=\"og:image\" content=\"";
        // line 50
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["logo"] ?? null), "html", null, true);
        yield "\" />
    <meta property=\"og:image:type\" content=\"image/png\">
    <meta property=\"og:image:width\" content=\"165\">
    <meta property=\"og:image:height\" content=\"62\">    
    <meta property=\"twitter:card\" content=\"summary_large_image\" />
    <meta property=\"twitter:url\" content=\"";
        // line 55
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getUrl("<front>"));
        yield "\" />
    <meta property=\"twitter:title\" content=\"";
        // line 56
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->safeJoin($this->env, ($context["head_title"] ?? null), " | "));
        yield "\" />
    <meta property=\"twitter:description\" content=\"";
        // line 57
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["descricao"] ?? null), "html", null, true);
        yield "\" />
    <meta property=\"twitter:image\" content=\"";
        // line 58
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["logo"] ?? null), "html", null, true);
        yield "\" />
    <css-placeholder token=\"";
        // line 59
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(($context["placeholder_token"] ?? null));
        yield "\">
    <js-placeholder token=\"";
        // line 60
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(($context["placeholder_token"] ?? null));
        yield "\">
  </head>
  <body";
        // line 62
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["attributes"] ?? null), "addClass", [($context["body_classes"] ?? null)], "method", false, false, true, 62), "html", null, true);
        yield " cz-shortcut-listen=\"true\">
    <a href=\"#main-content\" class=\"visually-hidden focusable skip-link\">
      ";
        // line 64
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(t("Skip to main content"));
        yield "
    </a>
    <div id=\"wrap\">
      ";
        // line 67
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "header_top", [], "any", false, false, true, 67) || CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "topbar", [], "any", false, false, true, 67))) {
            yield " 
        ";
            // line 68
            yield from $this->load((($context["directory"] ?? null) . "/templates/components/header/header.html.twig"), 68)->unwrap()->yield(CoreExtension::merge($context, ["topbar" => CoreExtension::getAttribute($this->env, $this->source,             // line 69
($context["page"] ?? null), "topbar", [], "any", false, false, true, 69), "header_top" => CoreExtension::getAttribute($this->env, $this->source,             // line 70
($context["page"] ?? null), "header_top", [], "any", false, false, true, 70), "header_bottom" => CoreExtension::getAttribute($this->env, $this->source,             // line 71
($context["page"] ?? null), "header_bottom", [], "any", false, false, true, 71), "header_main_navigation" => CoreExtension::getAttribute($this->env, $this->source,             // line 72
($context["page"] ?? null), "header_main_navigation", [], "any", false, false, true, 72)]));
            // line 73
            yield "          
      ";
        }
        // line 74
        yield "   

      ";
        // line 76
        yield from $this->unwrap()->yieldBlock('content', $context, $blocks);
        // line 81
        yield "
      ";
        // line 82
        if ((((((CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "footer_bottom", [], "any", false, false, true, 82) || CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "footer_col_1", [], "any", false, false, true, 82)) || CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "footer_col_2", [], "any", false, false, true, 82)) || CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "footer_col_3", [], "any", false, false, true, 82)) || CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "footer_col_4", [], "any", false, false, true, 82)) || CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "newsletter", [], "any", false, false, true, 82))) {
            // line 83
            yield "        ";
            yield from $this->load((($context["directory"] ?? null) . "/templates/components/footer/footer.html.twig"), 83)->unwrap()->yield(CoreExtension::merge($context, ["newsletter" => CoreExtension::getAttribute($this->env, $this->source,             // line 84
($context["page"] ?? null), "newsletter", [], "any", false, false, true, 84), "footer_col_1" => CoreExtension::getAttribute($this->env, $this->source,             // line 85
($context["page"] ?? null), "footer_col_1", [], "any", false, false, true, 85), "footer_col_2" => CoreExtension::getAttribute($this->env, $this->source,             // line 86
($context["page"] ?? null), "footer_col_2", [], "any", false, false, true, 86), "footer_col_3" => CoreExtension::getAttribute($this->env, $this->source,             // line 87
($context["page"] ?? null), "footer_col_3", [], "any", false, false, true, 87), "footer_col_4" => CoreExtension::getAttribute($this->env, $this->source,             // line 88
($context["page"] ?? null), "footer_col_4", [], "any", false, false, true, 88), "footer_bottom" => CoreExtension::getAttribute($this->env, $this->source,             // line 89
($context["page"] ?? null), "footer_bottom", [], "any", false, false, true, 89)]));
            // line 90
            yield "  
      ";
        }
        // line 91
        yield "      
    </div>
    <js-bottom-placeholder token=\"";
        // line 93
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(($context["placeholder_token"] ?? null));
        yield "\">
  </body>";
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["node_type", "alias", "is_front", "logged_in", "root_path", "db_offline", "html_attributes", "placeholder_token", "head_title", "descricao", "logo", "attributes", "page", "directory"]);        yield from [];
    }

    // line 76
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 77
        yield "        <main class=\"main\"> 
          ";
        // line 78
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["page"] ?? null), "html", null, true);
        yield "
        </main>
      ";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "themes/custom/saintgobanpam/templates/layout/html.html.twig";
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
        return array (  194 => 78,  191 => 77,  184 => 76,  176 => 93,  172 => 91,  168 => 90,  166 => 89,  165 => 88,  164 => 87,  163 => 86,  162 => 85,  161 => 84,  159 => 83,  157 => 82,  154 => 81,  152 => 76,  148 => 74,  144 => 73,  142 => 72,  141 => 71,  140 => 70,  139 => 69,  138 => 68,  134 => 67,  128 => 64,  123 => 62,  118 => 60,  114 => 59,  110 => 58,  106 => 57,  102 => 56,  98 => 55,  90 => 50,  86 => 49,  82 => 48,  78 => 47,  72 => 44,  68 => 43,  64 => 42,  60 => 41,  55 => 39,  52 => 38,  50 => 35,  49 => 34,  48 => 33,  47 => 32,  46 => 30,  45 => 29,  44 => 28,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "themes/custom/saintgobanpam/templates/layout/html.html.twig", "/var/www/html/web/themes/custom/saintgobanpam/templates/layout/html.html.twig");
    }
    
    public function ensureSecurityChecked(): void
    {
        if ($this->sandbox->isSandboxed($this->source)) {
            $this->checkSecurity();
        }
    }
    
    public function checkSecurity()
    {
        static $tags = ["set" => 28, "if" => 67, "include" => 68, "block" => 76];
        static $filters = ["clean_class" => 33, "escape" => 39, "raw" => 41, "safe_join" => 42, "t" => 64];
        static $functions = ["url" => 47];

        try {
            $this->sandbox->checkSecurity(
                [0 => "set", 1 => "if", 2 => "include", 3 => "block"],
                [0 => "clean_class", 1 => "escape", 2 => "raw", 3 => "safe_join", 4 => "t"],
                [0 => "url"],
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
