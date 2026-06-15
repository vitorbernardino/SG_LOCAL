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

/* themes/custom/saintgobanpam/templates/block/block--views-exposed-filter-block--downloads-block-2/form-element--textfield--downloads.html.twig */
class __TwigTemplate_266be8a2c322ee46c8e750f22469d7ef extends Template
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
        // line 49
        yield "<div class=\"custom-search-field\" id=\"customDownloadSearch\">
  ";
        // line 50
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["children"] ?? null), "html", null, true);
        yield "
  <svg width=\"21\" height=\"20\" viewBox=\"0 0 21 20\" fill=\"none\" xmlns=\"http://www.w3.org/2000/svg\">
    <path fill-rule=\"evenodd\" clip-rule=\"evenodd\" d=\"M8.8914 14.9993C10.4257 14.9993 11.8389 14.4811 12.9655 13.61L17.4439 18.0885C17.7694 18.4139 18.297 18.4139 18.6224 18.0885L18.6471 18.0638C18.9725 17.7383 18.9725 17.2107 18.6471 16.8853L14.1687 12.4069C15.0398 11.2802 15.5581 9.86697 15.5581 8.33268C15.5581 4.65078 12.5733 1.66602 8.8914 1.66602C5.2095 1.66602 2.22473 4.65078 2.22473 8.33268C2.22473 12.0146 5.2095 14.9993 8.8914 14.9993ZM14.5577 8.33222C14.5577 11.4618 12.0207 13.9989 8.89107 13.9989C5.76146 13.9989 3.22441 11.4618 3.22441 8.33222C3.22441 5.20261 5.76146 2.66556 8.89107 2.66556C12.0207 2.66556 14.5577 5.20261 14.5577 8.33222Z\" fill=\"#424242\"/>
  </svg>
</div>
";
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["children"]);        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "themes/custom/saintgobanpam/templates/block/block--views-exposed-filter-block--downloads-block-2/form-element--textfield--downloads.html.twig";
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
        return array (  46 => 50,  43 => 49,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "themes/custom/saintgobanpam/templates/block/block--views-exposed-filter-block--downloads-block-2/form-element--textfield--downloads.html.twig", "/var/www/html/web/themes/custom/saintgobanpam/templates/block/block--views-exposed-filter-block--downloads-block-2/form-element--textfield--downloads.html.twig");
    }
    
    public function ensureSecurityChecked(): void
    {
        if ($this->sandbox->isSandboxed($this->source)) {
            $this->checkSecurity();
        }
    }
    
    public function checkSecurity()
    {
        static $tags = [];
        static $filters = ["escape" => 50];
        static $functions = [];

        try {
            $this->sandbox->checkSecurity(
                [],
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
