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

/* themes/custom/saintgobanpam/templates/paragraphs/paragraph--page-header/paragraph--page-header.html.twig */
class __TwigTemplate_f2bb6868d56dfefff1b1c3cb73330650 extends Template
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
            'paragraph' => [$this, 'block_paragraph'],
            'content' => [$this, 'block_content'],
        ];
        $this->sandbox = $this->extensions[SandboxExtension::class];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 42
        $context["classes"] = ["overflow-hidden", "page-header", "paragraph", ("paragraph--type--" . \Drupal\Component\Utility\Html::getClass(CoreExtension::getAttribute($this->env, $this->source,         // line 46
($context["paragraph"] ?? null), "bundle", [], "any", false, false, true, 46))), (((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,         // line 47
($context["paragraph"] ?? null), "field_adicionar_mascara", [], "any", false, false, true, 47), "value", [], "any", false, false, true, 47)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("has-mask") : ("")), (((($tmp =         // line 48
($context["view_mode"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (("paragraph--view-mode--" . \Drupal\Component\Utility\Html::getClass(($context["view_mode"] ?? null)))) : ("")), (((($tmp =  !CoreExtension::getAttribute($this->env, $this->source,         // line 49
($context["paragraph"] ?? null), "isPublished", [], "method", false, false, true, 49)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("paragraph--unpublished") : (""))];
        // line 52
        yield "
";
        // line 53
        yield from $this->unwrap()->yieldBlock('paragraph', $context, $blocks);
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["paragraph", "view_mode", "data", "node", "attributes", "content", "loop"]);        yield from [];
    }

    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_paragraph(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 54
        yield "\t";
        if ((array_key_exists("data", $context) && array_key_exists("node", $context))) {
            // line 55
            yield "\t\t<section";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["attributes"] ?? null), "addClass", [($context["classes"] ?? null)], "method", false, false, true, 55), "html", null, true);
            yield " ";
            if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "field_imagem", [], "any", false, false, true, 55), "entity", [], "any", false, false, true, 55), "uri", [], "any", false, false, true, 55), "value", [], "any", false, false, true, 55) || CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["node"] ?? null), "field_image", [], "any", false, false, true, 55), "entity", [], "any", false, false, true, 55), "uri", [], "any", false, false, true, 55), "value", [], "any", false, false, true, 55))) {
                yield " style=\"background-image: url(";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->extensions['Drupal\Core\Template\TwigExtension']->getFileUrl((((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "field_imagem", [], "any", false, false, true, 55), "entity", [], "any", false, false, true, 55), "uri", [], "any", false, false, true, 55), "value", [], "any", false, false, true, 55)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "field_imagem", [], "any", false, false, true, 55), "entity", [], "any", false, false, true, 55), "uri", [], "any", false, false, true, 55), "value", [], "any", false, false, true, 55)) : (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["node"] ?? null), "field_image", [], "any", false, false, true, 55), "entity", [], "any", false, false, true, 55), "uri", [], "any", false, false, true, 55), "value", [], "any", false, false, true, 55)))), "html", null, true);
                yield ")\" ";
            }
            yield ">
\t\t\t<div class=\"container d-flex flex-column\">
      ";
            // line 57
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_custom_breadcrumbs", [], "any", false, false, true, 57), "value", [], "any", false, false, true, 57)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 58
                yield "        BATATA
      ";
            } else {
                // line 60
                yield "\t\t\t\t";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, Drupal\twig_tweak\TwigTweakExtension::drupalBreadcrumb(), "html", null, true);
                yield "
      ";
            }
            // line 62
            yield "
\t\t\t\t<h1 class=\"title\">";
            // line 63
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "field_titulo", [], "any", false, false, true, 63), "value", [], "any", false, false, true, 63), "html", null, true);
            yield "</h1>

\t\t\t\t";
            // line 65
            $context["field_subcategoria"] = CoreExtension::getAttribute($this->env, $this->source, (($_v0 = CoreExtension::getAttribute($this->env, $this->source, ($context["node"] ?? null), "field_subcategoria", [], "any", false, false, true, 65)) && is_array($_v0) || $_v0 instanceof ArrayAccess && in_array($_v0::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v0[0] ?? null) : CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["node"] ?? null), "field_subcategoria", [], "any", false, false, true, 65), 0, [], "array", false, false, true, 65)), "entity", [], "any", false, false, true, 65);
            // line 66
            yield "\t\t\t\t";
            $context["field_categoria"] = CoreExtension::getAttribute($this->env, $this->source, (($_v1 = CoreExtension::getAttribute($this->env, $this->source, ($context["node"] ?? null), "field_categoria", [], "any", false, false, true, 66)) && is_array($_v1) || $_v1 instanceof ArrayAccess && in_array($_v1::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v1[0] ?? null) : CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["node"] ?? null), "field_categoria", [], "any", false, false, true, 66), 0, [], "array", false, false, true, 66)), "entity", [], "any", false, false, true, 66);
            // line 67
            yield "
        ";
            // line 68
            if ((($context["field_subcategoria"] ?? null) || ($context["field_categoria"] ?? null))) {
                // line 69
                yield "          <div class=\"tags mt-4 d-flex align-items-center\">
            ";
                // line 70
                if ((($tmp = ($context["field_subcategoria"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 71
                    yield "              ";
                    $context["term"] = ($context["field_subcategoria"] ?? null);
                    // line 72
                    yield "              <small class=\"contextual-region tag\" style=\"--field_cor: ";
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, (($_v2 = (($_v3 = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["term"] ?? null), "field_cor", [], "any", false, false, true, 72), "value", [], "any", false, false, true, 72)) && is_array($_v3) || $_v3 instanceof ArrayAccess && in_array($_v3::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v3[0] ?? null) : CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["term"] ?? null), "field_cor", [], "any", false, false, true, 72), "value", [], "any", false, false, true, 72), 0, [], "array", false, false, true, 72))) && is_array($_v2) || $_v2 instanceof ArrayAccess && in_array($_v2::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v2["color_pickr"] ?? null) : CoreExtension::getAttribute($this->env, $this->source, (($_v4 = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["term"] ?? null), "field_cor", [], "any", false, false, true, 72), "value", [], "any", false, false, true, 72)) && is_array($_v4) || $_v4 instanceof ArrayAccess && in_array($_v4::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v4[0] ?? null) : CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["term"] ?? null), "field_cor", [], "any", false, false, true, 72), "value", [], "any", false, false, true, 72), 0, [], "array", false, false, true, 72)), "color_pickr", [], "array", false, false, true, 72)), "html", null, true);
                    yield "\" data-color=\"";
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, (($_v5 = (($_v6 = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["term"] ?? null), "field_cor", [], "any", false, false, true, 72), "value", [], "any", false, false, true, 72)) && is_array($_v6) || $_v6 instanceof ArrayAccess && in_array($_v6::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v6[0] ?? null) : CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["term"] ?? null), "field_cor", [], "any", false, false, true, 72), "value", [], "any", false, false, true, 72), 0, [], "array", false, false, true, 72))) && is_array($_v5) || $_v5 instanceof ArrayAccess && in_array($_v5::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v5["color_pickr"] ?? null) : CoreExtension::getAttribute($this->env, $this->source, (($_v7 = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["term"] ?? null), "field_cor", [], "any", false, false, true, 72), "value", [], "any", false, false, true, 72)) && is_array($_v7) || $_v7 instanceof ArrayAccess && in_array($_v7::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v7[0] ?? null) : CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["term"] ?? null), "field_cor", [], "any", false, false, true, 72), "value", [], "any", false, false, true, 72), 0, [], "array", false, false, true, 72)), "color_pickr", [], "array", false, false, true, 72)), "html", null, true);
                    yield "\">
                ";
                    // line 73
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["term"] ?? null), "name", [], "any", false, false, true, 73), "value", [], "any", false, false, true, 73), "html", null, true);
                    yield "
              </small>
            ";
                }
                // line 76
                yield "
            ";
                // line 77
                if ((($tmp = ($context["field_categoria"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 78
                    yield "              ";
                    $context["term"] = ($context["field_categoria"] ?? null);
                    // line 79
                    yield "              <small class=\"contextual-region tag\" style=\"--field_cor: ";
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, (($_v8 = (($_v9 = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["term"] ?? null), "field_cor", [], "any", false, false, true, 79), "value", [], "any", false, false, true, 79)) && is_array($_v9) || $_v9 instanceof ArrayAccess && in_array($_v9::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v9[0] ?? null) : CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["term"] ?? null), "field_cor", [], "any", false, false, true, 79), "value", [], "any", false, false, true, 79), 0, [], "array", false, false, true, 79))) && is_array($_v8) || $_v8 instanceof ArrayAccess && in_array($_v8::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v8["color_pickr"] ?? null) : CoreExtension::getAttribute($this->env, $this->source, (($_v10 = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["term"] ?? null), "field_cor", [], "any", false, false, true, 79), "value", [], "any", false, false, true, 79)) && is_array($_v10) || $_v10 instanceof ArrayAccess && in_array($_v10::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v10[0] ?? null) : CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["term"] ?? null), "field_cor", [], "any", false, false, true, 79), "value", [], "any", false, false, true, 79), 0, [], "array", false, false, true, 79)), "color_pickr", [], "array", false, false, true, 79)), "html", null, true);
                    yield "\" data-color=\"";
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, (($_v11 = (($_v12 = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["term"] ?? null), "field_cor", [], "any", false, false, true, 79), "value", [], "any", false, false, true, 79)) && is_array($_v12) || $_v12 instanceof ArrayAccess && in_array($_v12::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v12[0] ?? null) : CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["term"] ?? null), "field_cor", [], "any", false, false, true, 79), "value", [], "any", false, false, true, 79), 0, [], "array", false, false, true, 79))) && is_array($_v11) || $_v11 instanceof ArrayAccess && in_array($_v11::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v11["color_pickr"] ?? null) : CoreExtension::getAttribute($this->env, $this->source, (($_v13 = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["term"] ?? null), "field_cor", [], "any", false, false, true, 79), "value", [], "any", false, false, true, 79)) && is_array($_v13) || $_v13 instanceof ArrayAccess && in_array($_v13::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v13[0] ?? null) : CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["term"] ?? null), "field_cor", [], "any", false, false, true, 79), "value", [], "any", false, false, true, 79), 0, [], "array", false, false, true, 79)), "color_pickr", [], "array", false, false, true, 79)), "html", null, true);
                    yield "\">
                ";
                    // line 80
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["term"] ?? null), "name", [], "any", false, false, true, 80), "value", [], "any", false, false, true, 80), "html", null, true);
                    yield "
              </small>
            ";
                }
                // line 83
                yield "          </div>
        ";
            }
            // line 85
            yield "
        ";
            // line 86
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["node"] ?? null), "field_image", [], "any", false, false, true, 86), "entity", [], "any", false, false, true, 86), "uri", [], "any", false, false, true, 86), "value", [], "any", false, false, true, 86)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 87
                yield "          <img src=\"";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->extensions['Drupal\Core\Template\TwigExtension']->getFileUrl(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["node"] ?? null), "field_image", [], "any", false, false, true, 87), "entity", [], "any", false, false, true, 87), "uri", [], "any", false, false, true, 87), "value", [], "any", false, false, true, 87)), "html", null, true);
                yield "\" loading=\"lazy\" class=\"img-fluid thumbnail\" />
        ";
            }
            // line 89
            yield "\t\t\t</div>
\t\t</section>
\t";
        } else {
            // line 92
            yield "\t\t<section";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["attributes"] ?? null), "addClass", [($context["classes"] ?? null)], "method", false, false, true, 92), "html", null, true);
            yield " ";
            if ((CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "field_imagem", [], "any", false, false, true, 92) && CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_imagem", [], "any", false, false, true, 92), "entity", [], "any", false, false, true, 92), "uri", [], "any", false, false, true, 92), "value", [], "any", false, false, true, 92))) {
                yield " style=\"background-image: url(";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->extensions['Drupal\Core\Template\TwigExtension']->getFileUrl(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_imagem", [], "any", false, false, true, 92), "entity", [], "any", false, false, true, 92), "uri", [], "any", false, false, true, 92), "value", [], "any", false, false, true, 92)), "html", null, true);
                yield ")\" ";
            }
            yield ">
\t\t\t";
            // line 93
            yield from $this->unwrap()->yieldBlock('content', $context, $blocks);
            // line 121
            yield "\t\t</section>
\t";
        }
        yield from [];
    }

    // line 93
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 94
        yield "\t\t\t\t<div class=\"container";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_largura_completa", [], "any", false, false, true, 94), "value", [], "any", false, false, true, 94)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "-fluid ";
        }
        yield " d-flex flex-column\">
\t\t\t\t\t  ";
        // line 95
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_custom_breadcrumbs", [], "any", false, false, true, 95)) > 0)) {
            // line 96
            yield "              <nav class=\"system-breadcrumb d-block \" role=\"navigation\" aria-labelledby=\"system-breadcrumb\">
                <h2 id=\"system-breadcrumb\" class=\"visually-hidden\">";
            // line 97
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(t("Breadcrumb"));
            yield "</h2>
                <ol class=\"row gx-2 flex-wrap align-items-center\">
                ";
            // line 99
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_custom_breadcrumbs", [], "any", false, false, true, 99));
            $context['loop'] = [
              'parent' => $context['_parent'],
              'index0' => 0,
              'index'  => 1,
              'first'  => true,
            ];
            if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
                $length = count($context['_seq']);
                $context['loop']['revindex0'] = $length - 1;
                $context['loop']['revindex'] = $length;
                $context['loop']['length'] = $length;
                $context['loop']['last'] = 1 === $length;
            }
            foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
                // line 100
                yield "                  <li class=\"col-auto ps-2 pe-2\">
                    ";
                // line 101
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "value", [], "any", false, false, true, 101), "html", null, true);
                yield "
                  </li>
                  ";
                // line 103
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index", [], "any", false, false, true, 103) < Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_custom_breadcrumbs", [], "any", false, false, true, 103)))) {
                    // line 104
                    yield "                    <li class=\"col-auto ps-2 pe-2\">
                      <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"7\" height=\"12\" viewBox=\"0 0 7 12\" fill=\"none\">
                        <path d=\"M1 1L6 6L1 11\" stroke=\"#E14705\" stroke-width=\"1.5\" stroke-linecap=\"round\" stroke-linejoin=\"round\"/>
                      </svg>
                    </lI>
                  ";
                }
                // line 110
                yield "                ";
                ++$context['loop']['index0'];
                ++$context['loop']['index'];
                $context['loop']['first'] = false;
                if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                    --$context['loop']['revindex0'];
                    --$context['loop']['revindex'];
                    $context['loop']['last'] = 0 === $context['loop']['revindex0'];
                }
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['item'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 111
            yield "                </ol>
              </nav>
            ";
        } else {
            // line 114
            yield "              ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, Drupal\twig_tweak\TwigTweakExtension::drupalBreadcrumb(), "html", null, true);
            yield "
            ";
        }
        // line 116
        yield "
\t\t\t\t\t";
        // line 117
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "field_titulo", [], "any", false, false, true, 117), "html", null, true);
        yield "
\t\t\t\t\t";
        // line 118
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "field_resumo", [], "any", false, false, true, 118), "html", null, true);
        yield "
\t\t\t\t</div>
\t\t\t";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "themes/custom/saintgobanpam/templates/paragraphs/paragraph--page-header/paragraph--page-header.html.twig";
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
        return array (  284 => 118,  280 => 117,  277 => 116,  271 => 114,  266 => 111,  252 => 110,  244 => 104,  242 => 103,  237 => 101,  234 => 100,  217 => 99,  212 => 97,  209 => 96,  207 => 95,  200 => 94,  193 => 93,  186 => 121,  184 => 93,  173 => 92,  168 => 89,  162 => 87,  160 => 86,  157 => 85,  153 => 83,  147 => 80,  140 => 79,  137 => 78,  135 => 77,  132 => 76,  126 => 73,  119 => 72,  116 => 71,  114 => 70,  111 => 69,  109 => 68,  106 => 67,  103 => 66,  101 => 65,  96 => 63,  93 => 62,  87 => 60,  83 => 58,  81 => 57,  69 => 55,  66 => 54,  54 => 53,  51 => 52,  49 => 49,  48 => 48,  47 => 47,  46 => 46,  45 => 42,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "themes/custom/saintgobanpam/templates/paragraphs/paragraph--page-header/paragraph--page-header.html.twig", "/var/www/html/web/themes/custom/saintgobanpam/templates/paragraphs/paragraph--page-header/paragraph--page-header.html.twig");
    }
    
    public function ensureSecurityChecked(): void
    {
        if ($this->sandbox->isSandboxed($this->source)) {
            $this->checkSecurity();
        }
    }
    
    public function checkSecurity()
    {
        static $tags = ["set" => 42, "block" => 53, "if" => 54, "for" => 99];
        static $filters = ["clean_class" => 46, "escape" => 55, "length" => 95, "t" => 97];
        static $functions = ["file_url" => 55, "drupal_breadcrumb" => 60];

        try {
            $this->sandbox->checkSecurity(
                [0 => "set", 1 => "block", 2 => "if", 3 => "for"],
                [0 => "clean_class", 1 => "escape", 2 => "length", 3 => "t"],
                [0 => "file_url", 1 => "drupal_breadcrumb"],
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
