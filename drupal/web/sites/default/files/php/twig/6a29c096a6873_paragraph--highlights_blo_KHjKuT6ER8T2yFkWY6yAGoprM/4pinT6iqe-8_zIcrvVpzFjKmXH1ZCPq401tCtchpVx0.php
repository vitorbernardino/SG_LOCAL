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

/* themes/custom/saintgobanpam/templates/paragraphs/paragraph--highlights_block/paragraph--highlights_block.html.twig */
class __TwigTemplate_9f5d75da47edd4d1ddbc2ac869b64d5d extends Template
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
        ];
        $this->sandbox = $this->extensions[SandboxExtension::class];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 41
        yield "
";
        // line 42
        yield from $this->unwrap()->yieldBlock('paragraph', $context, $blocks);
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["paragraph", "view_mode"]);        yield from [];
    }

    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_paragraph(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 44
        $context["classes"] = [\Drupal\Component\Utility\Html::getClass(CoreExtension::getAttribute($this->env, $this->source,         // line 45
($context["paragraph"] ?? null), "bundle", [], "any", false, false, true, 45)), ("block-" . CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,         // line 46
($context["paragraph"] ?? null), "uuid", [], "any", false, false, true, 46), "value", [], "any", false, false, true, 46)), "paragraph", ("paragraph--type--" . \Drupal\Component\Utility\Html::getClass(CoreExtension::getAttribute($this->env, $this->source,         // line 48
($context["paragraph"] ?? null), "bundle", [], "any", false, false, true, 48))), (((($tmp =         // line 49
($context["view_mode"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (("paragraph--view-mode--" . \Drupal\Component\Utility\Html::getClass(($context["view_mode"] ?? null)))) : ("")), (((($tmp =  !CoreExtension::getAttribute($this->env, $this->source,         // line 50
($context["paragraph"] ?? null), "isPublished", [], "method", false, false, true, 50)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("paragraph--unpublished") : (""))];
        // line 53
        yield "<section
  class=\"paragraph--type--highlights-block\"
  style=\"background-image: url(";
        // line 55
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->extensions['Drupal\Core\Template\TwigExtension']->getFileUrl((($_v0 = $this->extensions['Drupal\saintgobanpamtwigextensions\Utils']->getImageById(CoreExtension::getAttribute($this->env, $this->source, (($_v1 = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_highlight_backgroud", [], "any", false, false, true, 55), "value", [], "any", false, false, true, 55)) && is_array($_v1) || $_v1 instanceof ArrayAccess && in_array($_v1::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v1[0] ?? null) : CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_highlight_backgroud", [], "any", false, false, true, 55), "value", [], "any", false, false, true, 55), 0, [], "array", false, false, true, 55)), "target_id", [], "any", false, false, true, 55))) && is_array($_v0) || $_v0 instanceof ArrayAccess && in_array($_v0::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v0["uri"] ?? null) : CoreExtension::getAttribute($this->env, $this->source, $this->extensions['Drupal\saintgobanpamtwigextensions\Utils']->getImageById(CoreExtension::getAttribute($this->env, $this->source, (($_v2 = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_highlight_backgroud", [], "any", false, false, true, 55), "value", [], "any", false, false, true, 55)) && is_array($_v2) || $_v2 instanceof ArrayAccess && in_array($_v2::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v2[0] ?? null) : CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_highlight_backgroud", [], "any", false, false, true, 55), "value", [], "any", false, false, true, 55), 0, [], "array", false, false, true, 55)), "target_id", [], "any", false, false, true, 55)), "uri", [], "array", false, false, true, 55))), "html", null, true);
        yield ")\"
  ";
        // line 56
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_section_id", [], "any", false, false, true, 56), "value", [], "any", false, false, true, 56)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 57
            yield "    id=\"";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_section_id", [], "any", false, false, true, 57), "value", [], "any", false, false, true, 57), "html", null, true);
            yield "\"
  ";
        }
        // line 59
        yield "  >
    <div class=\"container paragraph--type--highlights-block__container\">
        <article class=\"paragraph--type--highlights-block__item\" style=\"background-image: url(";
        // line 61
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->extensions['Drupal\Core\Template\TwigExtension']->getFileUrl((($_v3 = $this->extensions['Drupal\saintgobanpamtwigextensions\Utils']->getImageById(CoreExtension::getAttribute($this->env, $this->source, (($_v4 = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_first_highlight_card_backg", [], "any", false, false, true, 61), "value", [], "any", false, false, true, 61)) && is_array($_v4) || $_v4 instanceof ArrayAccess && in_array($_v4::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v4[0] ?? null) : CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_first_highlight_card_backg", [], "any", false, false, true, 61), "value", [], "any", false, false, true, 61), 0, [], "array", false, false, true, 61)), "target_id", [], "any", false, false, true, 61))) && is_array($_v3) || $_v3 instanceof ArrayAccess && in_array($_v3::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v3["uri"] ?? null) : CoreExtension::getAttribute($this->env, $this->source, $this->extensions['Drupal\saintgobanpamtwigextensions\Utils']->getImageById(CoreExtension::getAttribute($this->env, $this->source, (($_v5 = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_first_highlight_card_backg", [], "any", false, false, true, 61), "value", [], "any", false, false, true, 61)) && is_array($_v5) || $_v5 instanceof ArrayAccess && in_array($_v5::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v5[0] ?? null) : CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_first_highlight_card_backg", [], "any", false, false, true, 61), "value", [], "any", false, false, true, 61), 0, [], "array", false, false, true, 61)), "target_id", [], "any", false, false, true, 61)), "uri", [], "array", false, false, true, 61))), "html", null, true);
        yield ")\">
            ";
        // line 62
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_first_highlight_title", [], "any", false, false, true, 62), "value", [], "any", false, false, true, 62)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 63
            yield "                <h1 class=\"paragraph--type--highlights-block__title\">
                    ";
            // line 64
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_first_highlight_title", [], "any", false, false, true, 64), "value", [], "any", false, false, true, 64), "html", null, true);
            yield "
                </h1>
            ";
        }
        // line 67
        yield "            ";
        if ((($tmp = (($_v6 = (($_v7 = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_first_highlight_cta", [], "any", false, false, true, 67), "value", [], "any", false, false, true, 67)) && is_array($_v7) || $_v7 instanceof ArrayAccess && in_array($_v7::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v7[0] ?? null) : CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_first_highlight_cta", [], "any", false, false, true, 67), "value", [], "any", false, false, true, 67), 0, [], "array", false, false, true, 67))) && is_array($_v6) || $_v6 instanceof ArrayAccess && in_array($_v6::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v6["title"] ?? null) : CoreExtension::getAttribute($this->env, $this->source, (($_v8 = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_first_highlight_cta", [], "any", false, false, true, 67), "value", [], "any", false, false, true, 67)) && is_array($_v8) || $_v8 instanceof ArrayAccess && in_array($_v8::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v8[0] ?? null) : CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_first_highlight_cta", [], "any", false, false, true, 67), "value", [], "any", false, false, true, 67), 0, [], "array", false, false, true, 67)), "title", [], "array", false, false, true, 67))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 68
            yield "                <a class=\"paragraph--type--highlights-block__link\" target=\"_blank\" href=\"";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->extensions['Drupal\saintgobanpamtwigextensions\Utils']->handleCtaUri((($_v9 = (($_v10 = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_first_highlight_cta", [], "any", false, false, true, 68), "value", [], "any", false, false, true, 68)) && is_array($_v10) || $_v10 instanceof ArrayAccess && in_array($_v10::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v10[0] ?? null) : CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_first_highlight_cta", [], "any", false, false, true, 68), "value", [], "any", false, false, true, 68), 0, [], "array", false, false, true, 68))) && is_array($_v9) || $_v9 instanceof ArrayAccess && in_array($_v9::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v9["uri"] ?? null) : CoreExtension::getAttribute($this->env, $this->source, (($_v11 = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_first_highlight_cta", [], "any", false, false, true, 68), "value", [], "any", false, false, true, 68)) && is_array($_v11) || $_v11 instanceof ArrayAccess && in_array($_v11::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v11[0] ?? null) : CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_first_highlight_cta", [], "any", false, false, true, 68), "value", [], "any", false, false, true, 68), 0, [], "array", false, false, true, 68)), "uri", [], "array", false, false, true, 68))), "html", null, true);
            yield "\">
                    ";
            // line 69
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, (($_v12 = (($_v13 = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_first_highlight_cta", [], "any", false, false, true, 69), "value", [], "any", false, false, true, 69)) && is_array($_v13) || $_v13 instanceof ArrayAccess && in_array($_v13::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v13[0] ?? null) : CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_first_highlight_cta", [], "any", false, false, true, 69), "value", [], "any", false, false, true, 69), 0, [], "array", false, false, true, 69))) && is_array($_v12) || $_v12 instanceof ArrayAccess && in_array($_v12::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v12["title"] ?? null) : CoreExtension::getAttribute($this->env, $this->source, (($_v14 = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_first_highlight_cta", [], "any", false, false, true, 69), "value", [], "any", false, false, true, 69)) && is_array($_v14) || $_v14 instanceof ArrayAccess && in_array($_v14::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v14[0] ?? null) : CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_first_highlight_cta", [], "any", false, false, true, 69), "value", [], "any", false, false, true, 69), 0, [], "array", false, false, true, 69)), "title", [], "array", false, false, true, 69)), "html", null, true);
            yield "
                    <svg width=\"12\" height=\"10\" viewBox=\"0 0 12 10\" fill=\"none\" xmlns=\"http://www.w3.org/2000/svg\">
                        <path d=\"M8.8656 4.5983H10.1598L9.20177 3.72817L6.61217 1.37617L6.61193 1.37596C6.57228 1.33999 6.54025 1.29644 6.51774 1.24786C6.49524 1.19929 6.48271 1.14669 6.4809 1.09319C6.47909 1.0397 6.48804 0.986375 6.50722 0.936393C6.5264 0.886413 6.55541 0.840791 6.59254 0.802231L6.23663 0.459502L6.59255 0.80223C6.62968 0.76367 6.67417 0.732955 6.72339 0.711907C6.77261 0.690857 6.82556 0.679902 6.87909 0.679691C6.93262 0.679479 6.98565 0.690015 7.03504 0.710673C7.08442 0.731333 7.12916 0.761695 7.1666 0.799959L7.17498 0.808534L7.18377 0.816697L11.3797 4.7129C11.4171 4.74968 11.447 4.79349 11.4676 4.84183C11.4886 4.89132 11.4994 4.94453 11.4994 4.9983C11.4994 5.05206 11.4886 5.10528 11.4676 5.15477C11.447 5.20311 11.4171 5.24692 11.3797 5.2837L7.18377 9.1799L7.17498 9.18807L7.16659 9.19664C7.12916 9.2349 7.08442 9.26527 7.03504 9.28593C6.98565 9.30659 6.93262 9.31712 6.87909 9.31691C6.82556 9.3167 6.77261 9.30574 6.72339 9.28469C6.67417 9.26364 6.62968 9.23293 6.59255 9.19437C6.55541 9.15581 6.5264 9.11019 6.50722 9.06021C6.48804 9.01023 6.47909 8.9569 6.4809 8.9034C6.48271 8.8499 6.49524 8.79731 6.51774 8.74874C6.54025 8.70016 6.57228 8.65661 6.61193 8.62064L6.61216 8.62042L9.20177 6.26842L10.1598 5.3983H8.8656H0.9C0.793914 5.3983 0.692172 5.35616 0.617157 5.28114C0.542143 5.20613 0.5 5.10439 0.5 4.9983C0.5 4.89221 0.542142 4.79047 0.617157 4.71546C0.692172 4.64044 0.793914 4.5983 0.9 4.5983H8.8656Z\" fill=\"#FEB258\" stroke=\"#FEB258\"/>
                    </svg>
                </a>
            ";
        }
        // line 75
        yield "        </article>
        ";
        // line 76
        if (((($_v15 = (($_v16 = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_second_highlight_cta", [], "any", false, false, true, 76), "value", [], "any", false, false, true, 76)) && is_array($_v16) || $_v16 instanceof ArrayAccess && in_array($_v16::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v16[0] ?? null) : CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_second_highlight_cta", [], "any", false, false, true, 76), "value", [], "any", false, false, true, 76), 0, [], "array", false, false, true, 76))) && is_array($_v15) || $_v15 instanceof ArrayAccess && in_array($_v15::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v15["title"] ?? null) : CoreExtension::getAttribute($this->env, $this->source, (($_v17 = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_second_highlight_cta", [], "any", false, false, true, 76), "value", [], "any", false, false, true, 76)) && is_array($_v17) || $_v17 instanceof ArrayAccess && in_array($_v17::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v17[0] ?? null) : CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_second_highlight_cta", [], "any", false, false, true, 76), "value", [], "any", false, false, true, 76), 0, [], "array", false, false, true, 76)), "title", [], "array", false, false, true, 76)) || CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_second_highlight_title", [], "any", false, false, true, 76), "value", [], "any", false, false, true, 76))) {
            // line 77
            yield "        <article class=\"paragraph--type--highlights-block__item\" style=\"background-image: url(";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->extensions['Drupal\Core\Template\TwigExtension']->getFileUrl((($_v18 = $this->extensions['Drupal\saintgobanpamtwigextensions\Utils']->getImageById(CoreExtension::getAttribute($this->env, $this->source, (($_v19 = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_second_highlight_card_back", [], "any", false, false, true, 77), "value", [], "any", false, false, true, 77)) && is_array($_v19) || $_v19 instanceof ArrayAccess && in_array($_v19::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v19[0] ?? null) : CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_second_highlight_card_back", [], "any", false, false, true, 77), "value", [], "any", false, false, true, 77), 0, [], "array", false, false, true, 77)), "target_id", [], "any", false, false, true, 77))) && is_array($_v18) || $_v18 instanceof ArrayAccess && in_array($_v18::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v18["uri"] ?? null) : CoreExtension::getAttribute($this->env, $this->source, $this->extensions['Drupal\saintgobanpamtwigextensions\Utils']->getImageById(CoreExtension::getAttribute($this->env, $this->source, (($_v20 = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_second_highlight_card_back", [], "any", false, false, true, 77), "value", [], "any", false, false, true, 77)) && is_array($_v20) || $_v20 instanceof ArrayAccess && in_array($_v20::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v20[0] ?? null) : CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_second_highlight_card_back", [], "any", false, false, true, 77), "value", [], "any", false, false, true, 77), 0, [], "array", false, false, true, 77)), "target_id", [], "any", false, false, true, 77)), "uri", [], "array", false, false, true, 77))), "html", null, true);
            yield ")\">
            ";
            // line 78
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_second_highlight_title", [], "any", false, false, true, 78), "value", [], "any", false, false, true, 78)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 79
                yield "                <h1 class=\"paragraph--type--highlights-block__title\">
                    ";
                // line 80
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_second_highlight_title", [], "any", false, false, true, 80), "value", [], "any", false, false, true, 80), "html", null, true);
                yield "
                </h1>
            ";
            }
            // line 83
            yield "            ";
            if ((($tmp = (($_v21 = (($_v22 = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_second_highlight_cta", [], "any", false, false, true, 83), "value", [], "any", false, false, true, 83)) && is_array($_v22) || $_v22 instanceof ArrayAccess && in_array($_v22::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v22[0] ?? null) : CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_second_highlight_cta", [], "any", false, false, true, 83), "value", [], "any", false, false, true, 83), 0, [], "array", false, false, true, 83))) && is_array($_v21) || $_v21 instanceof ArrayAccess && in_array($_v21::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v21["title"] ?? null) : CoreExtension::getAttribute($this->env, $this->source, (($_v23 = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_second_highlight_cta", [], "any", false, false, true, 83), "value", [], "any", false, false, true, 83)) && is_array($_v23) || $_v23 instanceof ArrayAccess && in_array($_v23::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v23[0] ?? null) : CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_second_highlight_cta", [], "any", false, false, true, 83), "value", [], "any", false, false, true, 83), 0, [], "array", false, false, true, 83)), "title", [], "array", false, false, true, 83))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 84
                yield "                <a class=\"paragraph--type--highlights-block__link\" target=\"_blank\" href=\"";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->extensions['Drupal\saintgobanpamtwigextensions\Utils']->handleCtaUri((($_v24 = (($_v25 = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_second_highlight_cta", [], "any", false, false, true, 84), "value", [], "any", false, false, true, 84)) && is_array($_v25) || $_v25 instanceof ArrayAccess && in_array($_v25::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v25[0] ?? null) : CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_second_highlight_cta", [], "any", false, false, true, 84), "value", [], "any", false, false, true, 84), 0, [], "array", false, false, true, 84))) && is_array($_v24) || $_v24 instanceof ArrayAccess && in_array($_v24::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v24["uri"] ?? null) : CoreExtension::getAttribute($this->env, $this->source, (($_v26 = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_second_highlight_cta", [], "any", false, false, true, 84), "value", [], "any", false, false, true, 84)) && is_array($_v26) || $_v26 instanceof ArrayAccess && in_array($_v26::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v26[0] ?? null) : CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_second_highlight_cta", [], "any", false, false, true, 84), "value", [], "any", false, false, true, 84), 0, [], "array", false, false, true, 84)), "uri", [], "array", false, false, true, 84))), "html", null, true);
                yield "\">
                    ";
                // line 85
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, (($_v27 = (($_v28 = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_second_highlight_cta", [], "any", false, false, true, 85), "value", [], "any", false, false, true, 85)) && is_array($_v28) || $_v28 instanceof ArrayAccess && in_array($_v28::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v28[0] ?? null) : CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_second_highlight_cta", [], "any", false, false, true, 85), "value", [], "any", false, false, true, 85), 0, [], "array", false, false, true, 85))) && is_array($_v27) || $_v27 instanceof ArrayAccess && in_array($_v27::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v27["title"] ?? null) : CoreExtension::getAttribute($this->env, $this->source, (($_v29 = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_second_highlight_cta", [], "any", false, false, true, 85), "value", [], "any", false, false, true, 85)) && is_array($_v29) || $_v29 instanceof ArrayAccess && in_array($_v29::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v29[0] ?? null) : CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["paragraph"] ?? null), "field_second_highlight_cta", [], "any", false, false, true, 85), "value", [], "any", false, false, true, 85), 0, [], "array", false, false, true, 85)), "title", [], "array", false, false, true, 85)), "html", null, true);
                yield "
                    <svg width=\"12\" height=\"10\" viewBox=\"0 0 12 10\" fill=\"none\" xmlns=\"http://www.w3.org/2000/svg\">
                        <path d=\"M8.8656 4.5983H10.1598L9.20177 3.72817L6.61217 1.37617L6.61193 1.37596C6.57228 1.33999 6.54025 1.29644 6.51774 1.24786C6.49524 1.19929 6.48271 1.14669 6.4809 1.09319C6.47909 1.0397 6.48804 0.986375 6.50722 0.936393C6.5264 0.886413 6.55541 0.840791 6.59254 0.802231L6.23663 0.459502L6.59255 0.80223C6.62968 0.76367 6.67417 0.732955 6.72339 0.711907C6.77261 0.690857 6.82556 0.679902 6.87909 0.679691C6.93262 0.679479 6.98565 0.690015 7.03504 0.710673C7.08442 0.731333 7.12916 0.761695 7.1666 0.799959L7.17498 0.808534L7.18377 0.816697L11.3797 4.7129C11.4171 4.74968 11.447 4.79349 11.4676 4.84183C11.4886 4.89132 11.4994 4.94453 11.4994 4.9983C11.4994 5.05206 11.4886 5.10528 11.4676 5.15477C11.447 5.20311 11.4171 5.24692 11.3797 5.2837L7.18377 9.1799L7.17498 9.18807L7.16659 9.19664C7.12916 9.2349 7.08442 9.26527 7.03504 9.28593C6.98565 9.30659 6.93262 9.31712 6.87909 9.31691C6.82556 9.3167 6.77261 9.30574 6.72339 9.28469C6.67417 9.26364 6.62968 9.23293 6.59255 9.19437C6.55541 9.15581 6.5264 9.11019 6.50722 9.06021C6.48804 9.01023 6.47909 8.9569 6.4809 8.9034C6.48271 8.8499 6.49524 8.79731 6.51774 8.74874C6.54025 8.70016 6.57228 8.65661 6.61193 8.62064L6.61216 8.62042L9.20177 6.26842L10.1598 5.3983H8.8656H0.9C0.793914 5.3983 0.692172 5.35616 0.617157 5.28114C0.542143 5.20613 0.5 5.10439 0.5 4.9983C0.5 4.89221 0.542142 4.79047 0.617157 4.71546C0.692172 4.64044 0.793914 4.5983 0.9 4.5983H8.8656Z\" fill=\"#FEB258\" stroke=\"#FEB258\"/>
                    </svg>
                </a>
            ";
            }
            // line 91
            yield "        </article>
        ";
        }
        // line 93
        yield "   </div>
</section>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "themes/custom/saintgobanpam/templates/paragraphs/paragraph--highlights_block/paragraph--highlights_block.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  160 => 93,  156 => 91,  147 => 85,  142 => 84,  139 => 83,  133 => 80,  130 => 79,  128 => 78,  123 => 77,  121 => 76,  118 => 75,  109 => 69,  104 => 68,  101 => 67,  95 => 64,  92 => 63,  90 => 62,  86 => 61,  82 => 59,  76 => 57,  74 => 56,  70 => 55,  66 => 53,  64 => 50,  63 => 49,  62 => 48,  61 => 46,  60 => 45,  59 => 44,  47 => 42,  44 => 41,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "themes/custom/saintgobanpam/templates/paragraphs/paragraph--highlights_block/paragraph--highlights_block.html.twig", "/var/www/html/web/themes/custom/saintgobanpam/templates/paragraphs/paragraph--highlights_block/paragraph--highlights_block.html.twig");
    }
    
    public function ensureSecurityChecked(): void
    {
        if ($this->sandbox->isSandboxed($this->source)) {
            $this->checkSecurity();
        }
    }
    
    public function checkSecurity()
    {
        static $tags = ["block" => 42, "set" => 44, "if" => 56];
        static $filters = ["clean_class" => 45, "escape" => 55];
        static $functions = ["file_url" => 55, "get_image_by_id" => 55, "handle_cta_uri" => 68];

        try {
            $this->sandbox->checkSecurity(
                [0 => "block", 1 => "set", 2 => "if"],
                [0 => "clean_class", 1 => "escape"],
                [0 => "file_url", 1 => "get_image_by_id", 2 => "handle_cta_uri"],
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
