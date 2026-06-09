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

/* modules/custom/pam_download/templates/pam-download-form.html.twig */
class __TwigTemplate_9e902fe85fbfc2af1c0b50a104183fcc extends Template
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
        yield "<div class=\"pam-download-form__modal\">
    <span class=\"pam-download-form__modal--close\">
      <svg width=\"32\" height=\"32\" viewBox=\"0 0 32 32\" fill=\"none\" xmlns=\"http://www.w3.org/2000/svg\">
        <path d=\"M10.0477 8.35136C9.82018 8.1394 9.51931 8.024 9.20842 8.02948C8.89754 8.03497 8.60093 8.16091 8.38106 8.38077C8.1612 8.60063 8.03526 8.89725 8.02978 9.20813C8.02429 9.51901 8.13969 9.81988 8.35166 10.0474L14.3037 15.9994L8.35166 21.9514C8.23376 22.0612 8.1392 22.1937 8.07361 22.3409C8.00802 22.4881 7.97276 22.647 7.96991 22.8081C7.96707 22.9693 7.99671 23.1293 8.05706 23.2787C8.11742 23.4281 8.20725 23.5639 8.3212 23.6778C8.43515 23.7918 8.57088 23.8816 8.7203 23.942C8.86972 24.0023 9.02977 24.032 9.1909 24.0291C9.35202 24.0263 9.51092 23.991 9.65812 23.9254C9.80532 23.8598 9.9378 23.7653 10.0477 23.6474L15.9997 17.6954L21.9517 23.6474C22.0615 23.7653 22.194 23.8598 22.3412 23.9254C22.4884 23.991 22.6473 24.0263 22.8084 24.0291C22.9696 24.032 23.1296 24.0023 23.279 23.942C23.4284 23.8816 23.5642 23.7918 23.6781 23.6778C23.7921 23.5639 23.8819 23.4281 23.9423 23.2787C24.0026 23.1293 24.0323 22.9693 24.0294 22.8081C24.0266 22.647 23.9913 22.4881 23.9257 22.3409C23.8601 22.1937 23.7656 22.0612 23.6477 21.9514L17.6957 15.9994L23.6477 10.0474C23.8596 9.81988 23.975 9.51901 23.9695 9.20813C23.9641 8.89725 23.8381 8.60063 23.6183 8.38077C23.3984 8.16091 23.1018 8.03497 22.7909 8.02948C22.48 8.024 22.1791 8.1394 21.9517 8.35136L15.9997 14.3034L10.0477 8.35136Z\" fill=\"#6C6C6C\"/>
      </svg>
    </span>
    <h1 class=\"pam-download-form__title\">";
        // line 7
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(t("Preencha os campos para baixar o arquivo"));
        yield "</h1>
    ";
        // line 8
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "download_type", [], "any", false, false, true, 8), "html", null, true);
        yield "
    ";
        // line 9
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "download_name", [], "any", false, false, true, 9), "html", null, true);
        yield "
    ";
        // line 10
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "download_link", [], "any", false, false, true, 10), "html", null, true);
        yield "
    <span class=\"pam-download-form__mobile\">
      <div class=\"pam-download-form__row\">
          ";
        // line 13
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "name", [], "any", false, false, true, 13), "html", null, true);
        yield "
      </div>
      <div class=\"pam-download-form__row\">
          ";
        // line 16
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "phone", [], "any", false, false, true, 16), "html", null, true);
        yield "
          ";
        // line 17
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "email", [], "any", false, false, true, 17), "html", null, true);
        yield "
      </div>
      <div class=\"pam-download-form__row\">
          ";
        // line 20
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "company", [], "any", false, false, true, 20), "html", null, true);
        yield "
          ";
        // line 21
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "segment", [], "any", false, false, true, 21), "html", null, true);
        yield "
      </div>
      <div class=\"pam-download-form__row\">
          ";
        // line 24
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "acting", [], "any", false, false, true, 24), "html", null, true);
        yield "
      </div>
      <div class=\"pam-download-form__row\">
          ";
        // line 27
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "country", [], "any", false, false, true, 27), "html", null, true);
        yield "
          ";
        // line 28
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "state", [], "any", false, false, true, 28), "html", null, true);
        yield "
      </div>
      <div class=\"pam-download-form__row\">
          ";
        // line 31
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "city", [], "any", false, false, true, 31), "html", null, true);
        yield "
      </div>
      <div class=\"pam-download-form__row\">
          ";
        // line 34
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "newsletter", [], "any", false, false, true, 34), "html", null, true);
        yield "
      </div>
    </span>
    ";
        // line 37
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "element", [], "any", false, false, true, 37), "html", null, true);
        yield "
    ";
        // line 38
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "download_wrapper", [], "any", false, false, true, 38), "html", null, true);
        yield "
    <div class=\"pam-download-form__row\">
        <a href=\"#\" id=\"pam-download-form-cancel\" class=\"form-item cancel\">";
        // line 40
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(t("Cancelar"));
        yield "</a> ";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "submit", [], "any", false, false, true, 40), "html", null, true);
        yield "
        ";
        // line 41
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "actions", [], "any", false, false, true, 41), "html", null, true);
        yield "
    </div>
    ";
        // line 43
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "form_build_id", [], "any", false, false, true, 43), "html", null, true);
        yield "
    ";
        // line 44
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "form_token", [], "any", false, false, true, 44), "html", null, true);
        yield "
    ";
        // line 45
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "form_id", [], "any", false, false, true, 45), "html", null, true);
        yield "
</div>
";
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["form"]);        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "modules/custom/pam_download/templates/pam-download-form.html.twig";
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
        return array (  151 => 45,  147 => 44,  143 => 43,  138 => 41,  132 => 40,  127 => 38,  123 => 37,  117 => 34,  111 => 31,  105 => 28,  101 => 27,  95 => 24,  89 => 21,  85 => 20,  79 => 17,  75 => 16,  69 => 13,  63 => 10,  59 => 9,  55 => 8,  51 => 7,  43 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "modules/custom/pam_download/templates/pam-download-form.html.twig", "/var/www/html/web/modules/custom/pam_download/templates/pam-download-form.html.twig");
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
        static $filters = ["t" => 7, "escape" => 8];
        static $functions = [];

        try {
            $this->sandbox->checkSecurity(
                [],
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
