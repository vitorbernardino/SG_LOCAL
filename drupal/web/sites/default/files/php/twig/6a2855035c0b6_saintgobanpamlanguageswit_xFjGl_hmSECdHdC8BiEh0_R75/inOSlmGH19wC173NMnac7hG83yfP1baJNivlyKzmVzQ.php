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

/* modules/custom/saintgobanpamlanguageswitch/templates/saintgobanpamlanguageswitch.html.twig */
class __TwigTemplate_bf0cb8b451bc95c85092c3488523efc0 extends Template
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
        // line 2
        if ((CoreExtension::getAttribute($this->env, $this->source, (($_v0 = ($context["languages"] ?? null)) && is_array($_v0) || $_v0 instanceof ArrayAccess && in_array($_v0::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v0["current"] ?? null) : CoreExtension::getAttribute($this->env, $this->source, ($context["languages"] ?? null), "current", [], "array", false, false, true, 2)), "getId", [], "method", false, false, true, 2) == "pt-br")) {
            // line 3
            yield "  ";
            // line 4
            $context["countryList"] = [["lang" => "pt-br", "country" => "Brasil", "url" => "https://www.sgpam.com.br/"], ["lang" => "ar", "country" => "Argentina", "url" => "https://www.sgpam.com.ar"]];
        } else {
            // line 10
            yield "  ";
            // line 11
            $context["countryList"] = [["lang" => "ar", "country" => "Argentina", "url" => "https://www.sgpam.com.ar"], ["lang" => "pt-br", "country" => "Brasil", "url" => "https://www.sgpam.com.br/"]];
        }
        // line 17
        yield "
<div class=\"language-switch__wrapper\">
  <div class=\"language-switch__label\">";
        // line 19
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(t("Encontre o site da sua região."));
        yield "</div>
  <nav class=\"language-switch\">
      <span class=\"current-lang d-flex align-items-center justify-content-end\">
          <img alt=\"";
        // line 22
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, (($_v1 = ($context["countryList"] ?? null)) && is_array($_v1) || $_v1 instanceof ArrayAccess && in_array($_v1::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v1[0] ?? null) : CoreExtension::getAttribute($this->env, $this->source, ($context["countryList"] ?? null), 0, [], "array", false, false, true, 22)), "country", [], "any", false, false, true, 22), "html", null, true);
        yield "\" height=\"22\" loading=\"lazy\" src=\"";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, (((((($context["baseUrl"] ?? null) . "/") . ($context["path"] ?? null)) . "/assets/img/") . CoreExtension::getAttribute($this->env, $this->source, (($_v2 = ($context["countryList"] ?? null)) && is_array($_v2) || $_v2 instanceof ArrayAccess && in_array($_v2::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v2[0] ?? null) : CoreExtension::getAttribute($this->env, $this->source, ($context["countryList"] ?? null), 0, [], "array", false, false, true, 22)), "lang", [], "any", false, false, true, 22)) . ".svg"), "html", null, true);
        yield "\" />
          ";
        // line 23
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, (($_v3 = ($context["countryList"] ?? null)) && is_array($_v3) || $_v3 instanceof ArrayAccess && in_array($_v3::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v3[0] ?? null) : CoreExtension::getAttribute($this->env, $this->source, ($context["countryList"] ?? null), 0, [], "array", false, false, true, 23)), "country", [], "any", false, false, true, 23), "html", null, true);
        yield "
          <i class=\"fa-solid fa-angle-down\"></i>
      </span>
      <ul class=\"languages d-none flex-column\">
          ";
        // line 27
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["countryList"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["country"]) {
            // line 28
            yield "              ";
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["country"], "lang", [], "any", false, false, true, 28) != CoreExtension::getAttribute($this->env, $this->source, (($_v4 = ($context["countryList"] ?? null)) && is_array($_v4) || $_v4 instanceof ArrayAccess && in_array($_v4::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v4[0] ?? null) : CoreExtension::getAttribute($this->env, $this->source, ($context["countryList"] ?? null), 0, [], "array", false, false, true, 28)), "lang", [], "any", false, false, true, 28))) {
                // line 29
                yield "                  <li class=\"nav-item d-block\">
                      <a
                          title=\"";
                // line 31
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["country"], "lang", [], "any", false, false, true, 31), "html", null, true);
                yield "\"
                          class=\"d-flex align-items-center nav-link\"
                          href=\"";
                // line 33
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["country"], "url", [], "any", false, false, true, 33), "html", null, true);
                yield "\">
                          <img alt=\"";
                // line 34
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["country"], "lang", [], "any", false, false, true, 34), "html", null, true);
                yield "\" height=\"22\" loading=\"lazy\" src=\"";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, (((((($context["baseUrl"] ?? null) . "/") . ($context["path"] ?? null)) . "/assets/img/") . CoreExtension::getAttribute($this->env, $this->source, $context["country"], "lang", [], "any", false, false, true, 34)) . ".svg"), "html", null, true);
                yield "\" />
                          ";
                // line 35
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["country"], "country", [], "any", false, false, true, 35), "html", null, true);
                yield "
                      </a>
                  </li>
              ";
            }
            // line 39
            yield "          ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['country'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 40
        yield "      </ul>
  </nav>
</div>
";
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["languages", "baseUrl", "path"]);        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "modules/custom/saintgobanpamlanguageswitch/templates/saintgobanpamlanguageswitch.html.twig";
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
        return array (  117 => 40,  111 => 39,  104 => 35,  98 => 34,  94 => 33,  89 => 31,  85 => 29,  82 => 28,  78 => 27,  71 => 23,  65 => 22,  59 => 19,  55 => 17,  52 => 11,  50 => 10,  47 => 4,  45 => 3,  43 => 2,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "modules/custom/saintgobanpamlanguageswitch/templates/saintgobanpamlanguageswitch.html.twig", "/var/www/html/web/modules/custom/saintgobanpamlanguageswitch/templates/saintgobanpamlanguageswitch.html.twig");
    }
    
    public function ensureSecurityChecked(): void
    {
        if ($this->sandbox->isSandboxed($this->source)) {
            $this->checkSecurity();
        }
    }
    
    public function checkSecurity()
    {
        static $tags = ["if" => 2, "set" => 4, "for" => 27];
        static $filters = ["t" => 19, "escape" => 22];
        static $functions = [];

        try {
            $this->sandbox->checkSecurity(
                [0 => "if", 1 => "set", 2 => "for"],
                [0 => "t", 1 => "escape"],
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
