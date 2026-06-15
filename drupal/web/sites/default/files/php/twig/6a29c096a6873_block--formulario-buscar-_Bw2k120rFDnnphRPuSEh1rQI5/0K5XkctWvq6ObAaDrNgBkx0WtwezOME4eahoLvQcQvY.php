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

/* themes/custom/saintgobanpam/templates/block/block--formulario-buscar-no-sitepage/block--formulario-buscar-no-sitepage.html.twig */
class __TwigTemplate_d9f0598cf8d9a953f31d5bd037ed3160 extends Template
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
        // line 29
        $context["classes"] = ["block", ("block-" . \Drupal\Component\Utility\Html::getClass(CoreExtension::getAttribute($this->env, $this->source,         // line 31
($context["configuration"] ?? null), "provider", [], "any", false, false, true, 31))), ("block-" . \Drupal\Component\Utility\Html::getClass(        // line 32
($context["plugin_id"] ?? null)))];
        // line 35
        yield "
";
        // line 36
        yield from $this->unwrap()->yieldBlock('content', $context, $blocks);
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["configuration", "plugin_id", "header_tagline", "content"]);        yield from [];
    }

    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 37
        yield "<div class=\"d-flex align-items-center gap-5 w-md-50\">
  ";
        // line 38
        if ((($tmp = ($context["header_tagline"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 39
            yield "  <div class=\"pr-5 language-switch__label d-none d-md-block\">
    ";
            // line 40
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["header_tagline"] ?? null), "html", null, true);
            yield "
  </div>
  ";
        }
        // line 43
        yield "  <div class=\"search-block-form contextual-region block block-search container-inline\" >
    <form class=\"search-form p-0 m-0 search-block-form\" action=\"";
        // line 44
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, (($_v0 = ($context["content"] ?? null)) && is_array($_v0) || $_v0 instanceof ArrayAccess && in_array($_v0::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v0["#action"] ?? null) : CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "#action", [], "array", false, false, true, 44)), "html", null, true);
        yield "\" method=\"";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, (($_v1 = ($context["content"] ?? null)) && is_array($_v1) || $_v1 instanceof ArrayAccess && in_array($_v1::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v1["#method"] ?? null) : CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "#method", [], "array", false, false, true, 44)), "html", null, true);
        yield "\" id=\"";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, (($_v2 = ($context["content"] ?? null)) && is_array($_v2) || $_v2 instanceof ArrayAccess && in_array($_v2::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v2["#id"] ?? null) : CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "#id", [], "array", false, false, true, 44)), "html", null, true);
        yield "\" accept-charset=\"UTF-8\" data-once=\"form-updated\" data-drupal-form-fields=\"\" class=\"batatinha123\">
      <input class=\"w-100\" placeholder=\"";
        // line 45
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(t("Pesquise"));
        yield "\" type=\"";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, (($_v3 = (($_v4 = ($context["content"] ?? null)) && is_array($_v4) || $_v4 instanceof ArrayAccess && in_array($_v4::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v4["keys"] ?? null) : CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "keys", [], "array", false, false, true, 45))) && is_array($_v3) || $_v3 instanceof ArrayAccess && in_array($_v3::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v3["#type"] ?? null) : CoreExtension::getAttribute($this->env, $this->source, (($_v5 = ($context["content"] ?? null)) && is_array($_v5) || $_v5 instanceof ArrayAccess && in_array($_v5::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v5["keys"] ?? null) : CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "keys", [], "array", false, false, true, 45)), "#type", [], "array", false, false, true, 45)), "html", null, true);
        yield "\" name=\"";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, (($_v6 = (($_v7 = ($context["content"] ?? null)) && is_array($_v7) || $_v7 instanceof ArrayAccess && in_array($_v7::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v7["keys"] ?? null) : CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "keys", [], "array", false, false, true, 45))) && is_array($_v6) || $_v6 instanceof ArrayAccess && in_array($_v6::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v6["#name"] ?? null) : CoreExtension::getAttribute($this->env, $this->source, (($_v8 = ($context["content"] ?? null)) && is_array($_v8) || $_v8 instanceof ArrayAccess && in_array($_v8::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v8["keys"] ?? null) : CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "keys", [], "array", false, false, true, 45)), "#name", [], "array", false, false, true, 45)), "html", null, true);
        yield "\" />

      <button>
        <svg width=\"20\" height=\"20\" viewbox=\"0 0 20 20\" fill=\"none\" xmlns=\"http://www.w3.org/2000/svg\">
          <path fill-rule=\"evenodd\" clip-rule=\"evenodd\" d=\"M8.33366 14.9993C9.86783 14.9993 11.281 14.4811 12.4076 13.6102L16.8862 18.0888C17.2116 18.4143 17.7393 18.4142 18.0647 18.0888L18.0894 18.0641C18.4148 17.7387 18.4148 17.2111 18.0894 16.8856L13.6108 12.4071C14.482 11.2804 15.0003 9.86707 15.0003 8.33268C15.0003 4.65078 12.0156 1.66602 8.33366 1.66602C4.65176 1.66602 1.66699 4.65078 1.66699 8.33268C1.66699 12.0146 4.65176 14.9993 8.33366 14.9993ZM13.9999 8.33236C13.9999 11.462 11.4629 13.999 8.33325 13.999C5.20364 13.999 2.66659 11.462 2.66659 8.33236C2.66659 5.20274 5.20364 2.66569 8.33325 2.66569C11.4629 2.66569 13.9999 5.20274 13.9999 8.33236Z\" fill=\"#424242\"/>
        </svg>
      </button>
    </form>
  </div>
</div>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "themes/custom/saintgobanpam/templates/block/block--formulario-buscar-no-sitepage/block--formulario-buscar-no-sitepage.html.twig";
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
        return array (  88 => 45,  80 => 44,  77 => 43,  71 => 40,  68 => 39,  66 => 38,  63 => 37,  51 => 36,  48 => 35,  46 => 32,  45 => 31,  44 => 29,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "themes/custom/saintgobanpam/templates/block/block--formulario-buscar-no-sitepage/block--formulario-buscar-no-sitepage.html.twig", "/var/www/html/web/themes/custom/saintgobanpam/templates/block/block--formulario-buscar-no-sitepage/block--formulario-buscar-no-sitepage.html.twig");
    }
    
    public function ensureSecurityChecked(): void
    {
        if ($this->sandbox->isSandboxed($this->source)) {
            $this->checkSecurity();
        }
    }
    
    public function checkSecurity()
    {
        static $tags = ["set" => 29, "block" => 36, "if" => 38];
        static $filters = ["clean_class" => 31, "escape" => 40, "t" => 45];
        static $functions = [];

        try {
            $this->sandbox->checkSecurity(
                [0 => "set", 1 => "block", 2 => "if"],
                [0 => "clean_class", 1 => "escape", 2 => "t"],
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
