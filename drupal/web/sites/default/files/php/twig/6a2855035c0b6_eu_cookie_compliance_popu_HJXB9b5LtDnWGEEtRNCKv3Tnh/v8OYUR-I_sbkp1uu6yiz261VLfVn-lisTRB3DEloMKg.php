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

/* modules/contrib/eu_cookie_compliance/templates/eu_cookie_compliance_popup_info.html.twig */
class __TwigTemplate_3e1244d4a51b56e47c2e1f70cf708043 extends Template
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
        // line 40
        yield "
";
        // line 41
        if ((($tmp = ($context["privacy_settings_tab_label"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 42
            yield "  <button type=\"button\" class=\"eu-cookie-withdraw-tab\">";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["privacy_settings_tab_label"] ?? null), "html", null, true);
            yield "</button>
";
        }
        // line 44
        $context["classes"] = ["eu-cookie-compliance-banner", "eu-cookie-compliance-banner-info", ("eu-cookie-compliance-banner--" . \Drupal\Component\Utility\Html::getClass(        // line 47
($context["method"] ?? null)))];
        // line 49
        yield "<div aria-labelledby=\"popup-text\" ";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["attributes"] ?? null), "addClass", [($context["classes"] ?? null)], "method", false, false, true, 49), "html", null, true);
        yield ">
  <div class=\"popup-content info eu-cookie-compliance-content\">
    ";
        // line 51
        if ((($tmp = ($context["close_button_enabled"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 52
            yield "      <button class=\"eu-cookie-compliance-close-button\">Close</button>
    ";
        }
        // line 54
        yield "    <div id=\"popup-text\" class=\"eu-cookie-compliance-message\" role=\"document\">
      ";
        // line 55
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["message"] ?? null), "html", null, true);
        yield "
      ";
        // line 56
        if ((($tmp = ($context["more_info_button"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 57
            yield "        <button type=\"button\" class=\"find-more-button eu-cookie-compliance-more-button\">";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["more_info_button"] ?? null), "html", null, true);
            yield "</button>
      ";
        }
        // line 59
        yield "    </div>

    ";
        // line 61
        if ((($tmp = ($context["cookie_categories"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 62
            yield "      <div id=\"eu-cookie-compliance-categories\" class=\"eu-cookie-compliance-categories\">
        ";
            // line 63
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["cookie_categories"] ?? null));
            foreach ($context['_seq'] as $context["key"] => $context["category"]) {
                // line 64
                yield "          <div class=\"eu-cookie-compliance-category\">
            <div>
              <input type=\"checkbox\" name=\"cookie-categories\" class=\"eu-cookie-compliance-category-checkbox\" id=\"cookie-category-";
                // line 66
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $context["key"], "html", null, true);
                yield "\"
                     value=\"";
                // line 67
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $context["key"], "html", null, true);
                yield "\"
                     ";
                // line 68
                if (CoreExtension::inFilter(CoreExtension::getAttribute($this->env, $this->source, $context["category"], "checkbox_default_state", [], "any", false, false, true, 68), ["checked", "required"])) {
                    yield " checked ";
                }
                // line 69
                yield "                     ";
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["category"], "checkbox_default_state", [], "any", false, false, true, 69) == "required")) {
                    yield " disabled ";
                }
                yield " >
              <label for=\"cookie-category-";
                // line 70
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $context["key"], "html", null, true);
                yield "\">";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["category"], "label", [], "any", false, false, true, 70), "html", null, true);
                yield "</label>
            </div>
            ";
                // line 72
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["category"], "description", [], "any", false, false, true, 72)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 73
                    yield "              <div class=\"eu-cookie-compliance-category-description\">";
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["category"], "description", [], "any", false, false, true, 73), "html", null, true);
                    yield "</div>
            ";
                }
                // line 75
                yield "          </div>
        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['key'], $context['category'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 77
            yield "        ";
            if ((($tmp = ($context["save_preferences_button_label"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 78
                yield "          <div class=\"eu-cookie-compliance-categories-buttons\">
            <button type=\"button\"
                    class=\"eu-cookie-compliance-save-preferences-button ";
                // line 80
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["olivero_secondary_button_classes"] ?? null), "html", null, true);
                yield "\">";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["save_preferences_button_label"] ?? null), "html", null, true);
                yield "</button>
          </div>
        ";
            }
            // line 83
            yield "      </div>
    ";
        }
        // line 85
        yield "
    <div id=\"popup-buttons\" class=\"eu-cookie-compliance-buttons";
        // line 86
        if ((($tmp = ($context["cookie_categories"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield " eu-cookie-compliance-has-categories";
        }
        yield "\">
      ";
        // line 87
        if ((($tmp = ($context["tertiary_button_label"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 88
            yield "        <button type=\"button\" class=\"";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["tertiary_button_class"] ?? null), "html", null, true);
            yield "\">";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["tertiary_button_label"] ?? null), "html", null, true);
            yield "</button>
      ";
        }
        // line 90
        yield "      <button type=\"button\" class=\"";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["primary_button_class"] ?? null), "html", null, true);
        yield "\">";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["agree_button"] ?? null), "html", null, true);
        yield "</button>
      ";
        // line 91
        if ((($tmp = ($context["secondary_button_label"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 92
            yield "        <button type=\"button\" class=\"";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["secondary_button_class"] ?? null), "html", null, true);
            yield "\">";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["secondary_button_label"] ?? null), "html", null, true);
            yield "</button>
      ";
        }
        // line 94
        yield "    </div>
  </div>
</div>
";
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["privacy_settings_tab_label", "method", "attributes", "close_button_enabled", "message", "more_info_button", "cookie_categories", "save_preferences_button_label", "olivero_secondary_button_classes", "tertiary_button_label", "tertiary_button_class", "primary_button_class", "agree_button", "secondary_button_label", "secondary_button_class"]);        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "modules/contrib/eu_cookie_compliance/templates/eu_cookie_compliance_popup_info.html.twig";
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
        return array (  197 => 94,  189 => 92,  187 => 91,  180 => 90,  172 => 88,  170 => 87,  164 => 86,  161 => 85,  157 => 83,  149 => 80,  145 => 78,  142 => 77,  135 => 75,  129 => 73,  127 => 72,  120 => 70,  113 => 69,  109 => 68,  105 => 67,  101 => 66,  97 => 64,  93 => 63,  90 => 62,  88 => 61,  84 => 59,  78 => 57,  76 => 56,  72 => 55,  69 => 54,  65 => 52,  63 => 51,  57 => 49,  55 => 47,  54 => 44,  48 => 42,  46 => 41,  43 => 40,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "modules/contrib/eu_cookie_compliance/templates/eu_cookie_compliance_popup_info.html.twig", "/var/www/html/web/modules/contrib/eu_cookie_compliance/templates/eu_cookie_compliance_popup_info.html.twig");
    }
    
    public function ensureSecurityChecked(): void
    {
        if ($this->sandbox->isSandboxed($this->source)) {
            $this->checkSecurity();
        }
    }
    
    public function checkSecurity()
    {
        static $tags = ["if" => 41, "set" => 44, "for" => 63];
        static $filters = ["escape" => 42, "clean_class" => 47];
        static $functions = [];

        try {
            $this->sandbox->checkSecurity(
                [0 => "if", 1 => "set", 2 => "for"],
                [0 => "escape", 1 => "clean_class"],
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
