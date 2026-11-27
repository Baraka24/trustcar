<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\MacroNamespace;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Sandbox\SecurityNotAllowedTestError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* home.html.twig */
class __TwigTemplate_2b667cf5c90a56cf612e8620dc6662d7 extends Template
{
    private Source $source;
    /**
     * @var array<string, MacroNamespace>
     */
    private array $macros = [];
    private \Twig\Runtime\EscaperRuntime $escaper;

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->escaper = $env->getRuntime('Twig\Runtime\EscaperRuntime');

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        yield "<!doctype html>
<html lang=\"";
        // line 2
        yield (string) CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 2, $this->source); })()), "language", [], "any", false, false, false, 2);
        yield "\">
<head>
  <meta charset=\"utf-8\">
  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">
  <meta name=\"description\" content=\"";
        // line 6
        yield (string) CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 6, $this->source); })()), "description", [], "any", false, false, false, 6);
        yield "\">
  <meta name=\"theme-color\" content=\"#050514\">
  <meta property=\"og:title\" content=\"TrustCar Auto | Quality Japanese Vehicles\">
  <meta property=\"og:description\" content=\"";
        // line 9
        yield (string) CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 9, $this->source); })()), "description", [], "any", false, false, false, 9);
        yield "\">
  <meta property=\"og:image\" content=\"";
        // line 10
        yield (string) CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 10, $this->source); })()), "baseurl", [], "any", false, false, false, 10);
        yield "images/Pi7_TrustCarAutoLogo.png\">
  <meta property=\"og:type\" content=\"website\">
  <meta property=\"og:url\" content=\"";
        // line 12
        yield (string) CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 12, $this->source); })()), "baseurl", [], "any", false, false, false, 12);
        yield "\">
  <meta name=\"twitter:card\" content=\"summary_large_image\">
  <meta name=\"twitter:title\" content=\"TrustCar Auto\">
  <meta name=\"twitter:description\" content=\"";
        // line 15
        yield (string) CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 15, $this->source); })()), "description", [], "any", false, false, false, 15);
        yield "\">
  <meta name=\"twitter:image\" content=\"";
        // line 16
        yield (string) CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 16, $this->source); })()), "baseurl", [], "any", false, false, false, 16);
        yield "images/Pi7_TrustCarAutoLogo.png\">
  <title>TrustCar Auto | ";
        // line 17
        yield (string) CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 17, $this->source); })()), "title", [], "any", false, false, false, 17);
        yield "</title>
  <link rel=\"preconnect\" href=\"https://fonts.googleapis.com\">
  <link rel=\"preconnect\" href=\"https://fonts.gstatic.com\" crossorigin>
  <link href=\"https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap\" rel=\"stylesheet\">
  <link rel=\"icon\" type=\"image/png\" href=\"";
        // line 21
        yield (string) (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 21, $this->source); })()), "language", [], "any", false, false, false, 21) == "fr")) ? ("../") : (""));
        yield "images/favicon-rust.png\">
  <link rel=\"stylesheet\" href=\"";
        // line 22
        yield (string) (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 22, $this->source); })()), "language", [], "any", false, false, false, 22) == "fr")) ? ("../") : (""));
        yield "styles.css\">
</head>
<body>
  <header class=\"header\">
    <div class=\"container header-inner\">
      <a class=\"brand\" href=\"#top\" aria-label=\"";
        // line 27
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("TrustCar Auto home");
        yield "\">
        <img src=\"";
        // line 28
        yield (string) (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 28, $this->source); })()), "language", [], "any", false, false, false, 28) == "fr")) ? ("../") : (""));
        yield "images/TrustCarAutoLogo.png\" alt=\"\" width=\"500\" height=\"500\">
      </a>
      <nav class=\"navigation\" aria-label=\"";
        // line 30
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Main navigation");
        yield "\">
        <a href=\"#about\">";
        // line 31
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("About us");
        yield "</a>
        <a href=\"#process\">";
        // line 32
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("How it works");
        yield "</a>
        <a href=\"#deliveries\">";
        // line 33
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Our deliveries");
        yield "</a>
      </nav>
      <a class=\"language-switch\" href=\"";
        // line 35
        yield (string) (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 35, $this->source); })()), "language", [], "any", false, false, false, 35) == "fr")) ? ("../") : ("fr/"));
        yield "\" lang=\"";
        yield (string) (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 35, $this->source); })()), "language", [], "any", false, false, false, 35) == "fr")) ? ("en") : ("fr"));
        yield "\" hreflang=\"";
        yield (string) (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 35, $this->source); })()), "language", [], "any", false, false, false, 35) == "fr")) ? ("en") : ("fr"));
        yield "\">";
        yield (string) (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 35, $this->source); })()), "language", [], "any", false, false, false, 35) == "fr")) ? ("English") : ("Français"));
        yield "</a>
      <a class=\"button button-dark header-cta\" href=\"#contact\">";
        // line 36
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Get in touch");
        yield " <span aria-hidden=\"true\">↗</span></a>
      <details class=\"mobile-menu\">
        <summary>Menu <span aria-hidden=\"true\">☰</span></summary>
        <nav class=\"mobile-navigation\" aria-label=\"";
        // line 39
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Mobile navigation");
        yield "\">
          <a href=\"#about\">";
        // line 40
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("About us");
        yield "</a>
          <a href=\"#process\">";
        // line 41
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("How it works");
        yield "</a>
          <a href=\"#deliveries\">";
        // line 42
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Our deliveries");
        yield "</a>
          <a href=\"#contact\">";
        // line 43
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Get in touch");
        yield "</a>
        </nav>
      </details>
    </div>
  </header>

  <main id=\"top\">
    <section class=\"hero\">
      <div class=\"hero-image\" role=\"img\" aria-label=\"";
        // line 51
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("A car on an open road");
        yield "\"></div>
      <div class=\"hero-shade\"></div>
      <div class=\"container hero-content\">
        <div class=\"eyebrow hero-eyebrow\"><span class=\"eyebrow-line\"></span> ";
        // line 54
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("JAPAN TO DR CONGO");
        yield "</div>
        <h1>";
        // line 55
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("A better journey");
        yield "<br>";
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("starts with");
        yield " <em>";
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("trust.");
        yield "</em></h1>
        <p>";
        // line 56
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Quality Japanese vehicles, thoughtfully sourced and safely delivered to your driveway.");
        yield "</p>
        <div class=\"hero-actions\">
          <a class=\"button button-light\" href=\"#process\">";
        // line 58
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Discover how it works");
        yield " <span aria-hidden=\"true\">↗</span></a>
          <a class=\"hero-link\" href=\"#about\">";
        // line 59
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Get to know us");
        yield " <span aria-hidden=\"true\">↓</span></a>
        </div>
      </div>
      <div class=\"container hero-bottom\">
        <span>";
        // line 63
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("YOUR JOURNEY, OUR COMMITMENT");
        yield "</span>
        <span>01 / 04</span>
      </div>
    </section>

    <div class=\"promise-strip\">
      <div class=\"container promise-inner\">
        <span><span class=\"promise-icon\">✳</span> ";
        // line 70
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Carefully selected vehicles");
        yield "</span>
        <span><span class=\"promise-icon\">✳</span> ";
        // line 71
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("A transparent process");
        yield "</span>
        <span><span class=\"promise-icon\">✳</span> ";
        // line 72
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Delivered with care");
        yield "</span>
      </div>
    </div>

    <section class=\"section about\" id=\"about\">
      <div class=\"container about-grid\">
        <div>
          <div class=\"eyebrow\"><span class=\"eyebrow-line\"></span> ";
        // line 79
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("THE TRUSTCAR DIFFERENCE");
        yield "</div>
          <h2>";
        // line 80
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("More than a car.");
        yield "<br><em>";
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Peace of mind.");
        yield "</em></h2>
        </div>
        <div class=\"about-copy\">
          <p class=\"lead\">";
        // line 83
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Finding the right car should feel exciting, not uncertain.");
        yield "</p>
          <p>";
        // line 84
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("At TrustCar Auto, we connect you with high-quality Japanese vehicles and guide you through every step of the import journey. Based in Butembo and working online, we\x27re here to make the road from Japan to the Democratic Republic of the Congo a little simpler.");
        yield "</p>
          <a class=\"text-link\" href=\"#process\">";
        // line 85
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("See how we work");
        yield " <span aria-hidden=\"true\">↗</span></a>
        </div>
      </div>
      <div class=\"container values\">
        <article><span class=\"value-number\">01</span><h3>";
        // line 89
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Trust, first");
        yield "</h3><p>";
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Clear communication and a process you can follow.");
        yield "</p></article>
        <article><span class=\"value-number\">02</span><h3>";
        // line 90
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Quality matters");
        yield "</h3><p>";
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Carefully selected, inspected vehicles from Japan.");
        yield "</p></article>
        <article><span class=\"value-number\">03</span><h3>";
        // line 91
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Here for you");
        yield "</h3><p>";
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Professional support from selection to delivery.");
        yield "</p></article>
      </div>
    </section>

    <section class=\"section process\" id=\"process\">
      <div class=\"container\">
        <div class=\"section-heading\">
          <div><div class=\"eyebrow\"><span class=\"eyebrow-line\"></span> ";
        // line 98
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("SIMPLE & TRANSPARENT");
        yield "</div><h2>";
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("From Japan to");
        yield "<br><em>";
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("your driveway.");
        yield "</em></h2></div>
          <p>";
        // line 99
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Your next vehicle is closer than you think. We keep you informed throughout the journey.");
        yield "</p>
        </div>
        <div class=\"steps\">
          <article class=\"step\"><span class=\"step-num\">01</span><div class=\"step-line\"></div><h3>";
        // line 102
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Choose your vehicle");
        yield "</h3><p>";
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Tell us what you\x27re looking for. We\x27ll help you find a quality Japanese vehicle that fits your needs.");
        yield "</p></article>
          <article class=\"step\"><span class=\"step-num\">02</span><div class=\"step-line\"></div><h3>";
        // line 103
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Pay 70% upfront");
        yield "</h3><p>";
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Once you\x27ve chosen your car, pay 70% of the required amount to begin the import process.");
        yield "</p></article>
          <article class=\"step\"><span class=\"step-num\">03</span><div class=\"step-line\"></div><h3>";
        // line 104
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Follow the journey");
        yield "</h3><p>";
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Stay informed as your vehicle makes its way from Japan to the Democratic Republic of the Congo.");
        yield "</p></article>
          <article class=\"step\"><span class=\"step-num\">04</span><div class=\"step-line\"></div><h3>";
        // line 105
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Take delivery");
        yield "</h3><p>";
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Pay the remaining balance once your vehicle reaches you. Then it\x27s time to enjoy the drive.");
        yield "</p></article>
        </div>
        <p class=\"process-note\">";
        // line 107
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Payment and delivery details are confirmed with you before purchase.");
        yield "</p>
      </div>
    </section>

    <section class=\"section deliveries\" id=\"deliveries\">
      <div class=\"container\">
        <div class=\"section-heading\">
          <div><div class=\"eyebrow\"><span class=\"eyebrow-line\"></span> ";
        // line 114
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("THE JOURNEY IN PICTURES");
        yield "</div><h2>";
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Delivered with care.");
        yield "<br><em>";
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Driven with confidence.");
        yield "</em></h2></div>
          <p>";
        // line 115
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Every delivery has a story. Explore the vehicles that have made the journey to their new owners.");
        yield "</p>
        </div>
        ";
        // line 117
        $context["gallery"] = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 117, $this->source); })()), "data", [], "any", false, false, false, 117), "vehicles", [], "any", false, false, false, 117);
        // line 118
        yield "        ";
        if (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["gallery"]) || array_key_exists("gallery", $context) ? $context["gallery"] : (function () { throw new RuntimeError('Variable "gallery" does not exist.', 118, $this->source); })()), "cloud_name", [], "any", false, false, false, 118)) && $tmp instanceof Markup ? (string) $tmp : $tmp) &&  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, (isset($context["gallery"]) || array_key_exists("gallery", $context) ? $context["gallery"] : (function () { throw new RuntimeError('Variable "gallery" does not exist.', 118, $this->source); })()), "vehicles", [], "any", false, false, false, 118)))) {
            // line 119
            yield "          ";
            $context["reversedVehicles"] = Twig\Extension\CoreExtension::reverse($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["gallery"]) || array_key_exists("gallery", $context) ? $context["gallery"] : (function () { throw new RuntimeError('Variable "gallery" does not exist.', 119, $this->source); })()), "vehicles", [], "any", false, false, false, 119));
            // line 120
            yield "          ";
            $context["itemsPerPage"] = 6;
            // line 121
            yield "          ";
            $context["remainder"] = (Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["reversedVehicles"]) || array_key_exists("reversedVehicles", $context) ? $context["reversedVehicles"] : (function () { throw new RuntimeError('Variable "reversedVehicles" does not exist.', 121, $this->source); })())) % (isset($context["itemsPerPage"]) || array_key_exists("itemsPerPage", $context) ? $context["itemsPerPage"] : (function () { throw new RuntimeError('Variable "itemsPerPage" does not exist.', 121, $this->source); })()));
            // line 122
            yield "          ";
            $context["totalPages"] = (Twig\Extension\CoreExtension::round((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["reversedVehicles"]) || array_key_exists("reversedVehicles", $context) ? $context["reversedVehicles"] : (function () { throw new RuntimeError('Variable "reversedVehicles" does not exist.', 122, $this->source); })())) / (isset($context["itemsPerPage"]) || array_key_exists("itemsPerPage", $context) ? $context["itemsPerPage"] : (function () { throw new RuntimeError('Variable "itemsPerPage" does not exist.', 122, $this->source); })())), 0, "floor") + ((((isset($context["remainder"]) || array_key_exists("remainder", $context) ? $context["remainder"] : (function () { throw new RuntimeError('Variable "remainder" does not exist.', 122, $this->source); })()) > 0)) ? (1) : (0)));
            // line 123
            yield "          <div class=\"gallery\" data-items-per-page=\"";
            yield (string) (isset($context["itemsPerPage"]) || array_key_exists("itemsPerPage", $context) ? $context["itemsPerPage"] : (function () { throw new RuntimeError('Variable "itemsPerPage" does not exist.', 123, $this->source); })());
            yield "\" data-total-pages=\"";
            yield (string) (isset($context["totalPages"]) || array_key_exists("totalPages", $context) ? $context["totalPages"] : (function () { throw new RuntimeError('Variable "totalPages" does not exist.', 123, $this->source); })());
            yield "\" data-current-page=\"1\">
            ";
            // line 124
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["reversedVehicles"]) || array_key_exists("reversedVehicles", $context) ? $context["reversedVehicles"] : (function () { throw new RuntimeError('Variable "reversedVehicles" does not exist.', 124, $this->source); })()));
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
            foreach ($context['_seq'] as $context["_key"] => $context["vehicle"]) {
                // line 125
                yield "              ";
                $context["pageNum"] = (Twig\Extension\CoreExtension::round((CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index0", [], "any", false, false, false, 125) / (isset($context["itemsPerPage"]) || array_key_exists("itemsPerPage", $context) ? $context["itemsPerPage"] : (function () { throw new RuntimeError('Variable "itemsPerPage" does not exist.', 125, $this->source); })())), 0, "floor") + 1);
                // line 126
                yield "              <article class=\"vehicle-card\" data-page=\"";
                yield (string) (isset($context["pageNum"]) || array_key_exists("pageNum", $context) ? $context["pageNum"] : (function () { throw new RuntimeError('Variable "pageNum" does not exist.', 126, $this->source); })());
                yield "\" ";
                if (((isset($context["pageNum"]) || array_key_exists("pageNum", $context) ? $context["pageNum"] : (function () { throw new RuntimeError('Variable "pageNum" does not exist.', 126, $this->source); })()) != 1)) {
                    yield "style=\"display:none;\"";
                }
                yield ">
                ";
                // line 127
                $context["vehicle_title"] = (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 127, $this->source); })()), "language", [], "any", false, false, false, 127) == "fr")) ? (((CoreExtension::getAttribute($this->env, $this->source, $context["vehicle"], "title_fr", [], "any", true, true, false, 127)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["vehicle"], "title_fr", [], "any", false, false, false, 127), CoreExtension::getAttribute($this->env, $this->source, $context["vehicle"], "title", [], "any", false, false, false, 127))) : (CoreExtension::getAttribute($this->env, $this->source, $context["vehicle"], "title", [], "any", false, false, false, 127)))) : (CoreExtension::getAttribute($this->env, $this->source, $context["vehicle"], "title", [], "any", false, false, false, 127)));
                // line 128
                yield "                ";
                $context["vehicle_alt"] = (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 128, $this->source); })()), "language", [], "any", false, false, false, 128) == "fr")) ? (((CoreExtension::getAttribute($this->env, $this->source, $context["vehicle"], "alt_fr", [], "any", true, true, false, 128)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["vehicle"], "alt_fr", [], "any", false, false, false, 128), (isset($context["vehicle_title"]) || array_key_exists("vehicle_title", $context) ? $context["vehicle_title"] : (function () { throw new RuntimeError('Variable "vehicle_title" does not exist.', 128, $this->source); })()))) : ((isset($context["vehicle_title"]) || array_key_exists("vehicle_title", $context) ? $context["vehicle_title"] : (function () { throw new RuntimeError('Variable "vehicle_title" does not exist.', 128, $this->source); })())))) : (((CoreExtension::getAttribute($this->env, $this->source, $context["vehicle"], "alt", [], "any", true, true, false, 128)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["vehicle"], "alt", [], "any", false, false, false, 128), (isset($context["vehicle_title"]) || array_key_exists("vehicle_title", $context) ? $context["vehicle_title"] : (function () { throw new RuntimeError('Variable "vehicle_title" does not exist.', 128, $this->source); })()))) : ((isset($context["vehicle_title"]) || array_key_exists("vehicle_title", $context) ? $context["vehicle_title"] : (function () { throw new RuntimeError('Variable "vehicle_title" does not exist.', 128, $this->source); })())))));
                // line 129
                yield "                ";
                $context["vehicle_description"] = (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 129, $this->source); })()), "language", [], "any", false, false, false, 129) == "fr")) ? (((CoreExtension::getAttribute($this->env, $this->source, $context["vehicle"], "description_fr", [], "any", true, true, false, 129)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["vehicle"], "description_fr", [], "any", false, false, false, 129), "")) : (""))) : (((CoreExtension::getAttribute($this->env, $this->source, $context["vehicle"], "description", [], "any", true, true, false, 129)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["vehicle"], "description", [], "any", false, false, false, 129), "")) : (""))));
                // line 130
                yield "                <a class=\"vehicle-image-link\" href=\"https://res.cloudinary.com/";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["gallery"]) || array_key_exists("gallery", $context) ? $context["gallery"] : (function () { throw new RuntimeError('Variable "gallery" does not exist.', 130, $this->source); })()), "cloud_name", [], "any", false, false, false, 130), "html_attr");
                yield "/image/upload/";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["vehicle"], "public_id", [], "any", false, false, false, 130), "html_attr");
                yield "\" target=\"_blank\" rel=\"noopener noreferrer\" aria-label=\"";
                yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("View full image of %vehicle% (opens in a new tab)", ["%vehicle%" => (isset($context["vehicle_alt"]) || array_key_exists("vehicle_alt", $context) ? $context["vehicle_alt"] : (function () { throw new RuntimeError('Variable "vehicle_alt" does not exist.', 130, $this->source); })())]), "html_attr");
                yield "\">
                  <img src=\"https://res.cloudinary.com/";
                // line 131
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["gallery"]) || array_key_exists("gallery", $context) ? $context["gallery"] : (function () { throw new RuntimeError('Variable "gallery" does not exist.', 131, $this->source); })()), "cloud_name", [], "any", false, false, false, 131), "html_attr");
                yield "/image/upload/f_auto,q_auto,c_fill,w_1000,h_700/";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["vehicle"], "public_id", [], "any", false, false, false, 131), "html_attr");
                yield "\" alt=\"";
                yield (string) $this->escaper->escape((isset($context["vehicle_alt"]) || array_key_exists("vehicle_alt", $context) ? $context["vehicle_alt"] : (function () { throw new RuntimeError('Variable "vehicle_alt" does not exist.', 131, $this->source); })()), "html_attr");
                yield "\" loading=\"lazy\" width=\"1000\" height=\"700\">
                </a>
                <div class=\"vehicle-details\"><div><span class=\"card-label\">";
                // line 133
                yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("DELIVERED VEHICLE");
                yield "</span><h3>";
                yield (string) (isset($context["vehicle_title"]) || array_key_exists("vehicle_title", $context) ? $context["vehicle_title"] : (function () { throw new RuntimeError('Variable "vehicle_title" does not exist.', 133, $this->source); })());
                yield "</h3>";
                if ((($tmp = (isset($context["vehicle_description"]) || array_key_exists("vehicle_description", $context) ? $context["vehicle_description"] : (function () { throw new RuntimeError('Variable "vehicle_description" does not exist.', 133, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    yield "<p>";
                    yield (string) (isset($context["vehicle_description"]) || array_key_exists("vehicle_description", $context) ? $context["vehicle_description"] : (function () { throw new RuntimeError('Variable "vehicle_description" does not exist.', 133, $this->source); })());
                    yield "</p>";
                }
                yield "</div><span class=\"card-arrow\" aria-hidden=\"true\">↗</span></div>
              </article>
            ";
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
            unset($context['_seq'], $context['_key'], $context['vehicle'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
            // line 136
            yield "          </div>
          ";
            // line 137
            if (((isset($context["totalPages"]) || array_key_exists("totalPages", $context) ? $context["totalPages"] : (function () { throw new RuntimeError('Variable "totalPages" does not exist.', 137, $this->source); })()) > 1)) {
                // line 138
                yield "            <div class=\"pagination\">
              <a href=\"#deliveries\" class=\"pagination-link first-btn\" onclick=\"goToPage(1)\">";
                // line 139
                yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("First");
                yield "</a>
              <a href=\"#deliveries\" class=\"pagination-link prev-btn\" onclick=\"goToPage(currentPageNum - 1)\">";
                // line 140
                yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Previous");
                yield "</a>
              <span class=\"page-numbers\">
                ";
                // line 142
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(range(1, ((isset($context["totalPages"]) || array_key_exists("totalPages", $context) ? $context["totalPages"] : (function () { throw new RuntimeError('Variable "totalPages" does not exist.', 142, $this->source); })()) + 1)));
                foreach ($context['_seq'] as $context["_key"] => $context["page_num"]) {
                    // line 143
                    yield "                  <a href=\"#deliveries\" class=\"pagination-link page-btn\" data-page=\"";
                    yield (string) $context["page_num"];
                    yield "\" onclick=\"goToPage(";
                    yield (string) $context["page_num"];
                    yield ")\">";
                    yield (string) $context["page_num"];
                    yield "</a>
                ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['page_num'], $context['_parent']);
                $context = array_intersect_key($context, $_parent);
                $context += $_parent;
                // line 145
                yield "              </span>
              <a href=\"#deliveries\" class=\"pagination-link next-btn\" onclick=\"goToPage(currentPageNum + 1)\">";
                // line 146
                yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Next");
                yield "</a>
              <a href=\"#deliveries\" class=\"pagination-link last-btn\" onclick=\"goToPage(";
                // line 147
                yield (string) (isset($context["totalPages"]) || array_key_exists("totalPages", $context) ? $context["totalPages"] : (function () { throw new RuntimeError('Variable "totalPages" does not exist.', 147, $this->source); })());
                yield ")\">";
                yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Last");
                yield "</a>
            </div>
          ";
            }
            // line 150
            yield "        ";
        } else {
            // line 151
            yield "          <div class=\"gallery-empty\"><span class=\"empty-icon\" aria-hidden=\"true\">✳</span><div><h3>";
            yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Good journeys are worth sharing.");
            yield "</h3><p>";
            yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Our delivery gallery is coming soon. Check back for vehicles delivered by TrustCar Auto.");
            yield "</p></div></div>
        ";
        }
        // line 153
        yield "      </div>
    </section>

    <section class=\"contact\" id=\"contact\">
      <div class=\"container contact-inner\">
        <div>
          <div class=\"eyebrow light-eyebrow\"><span class=\"eyebrow-line\"></span> ";
        // line 159
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("LET\x27S GET YOU MOVING");
        yield "</div>
          <h2>";
        // line 160
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Your next chapter");
        yield "<br>";
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("starts");
        yield " <em>";
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("here.");
        yield "</em></h2>
          <p>";
        // line 161
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Have a vehicle in mind? Let\x27s make the journey together.");
        yield "</p>
          <div class=\"contact-actions\">
            ";
        // line 163
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 163, $this->source); })()), "data", [], "any", false, false, false, 163), "business", [], "any", false, false, false, 163), "whatsapp", [], "any", false, false, false, 163)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 164
            yield "              <a class=\"button button-whatsapp\" href=\"https://wa.me/";
            yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::replace(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 164, $this->source); })()), "data", [], "any", false, false, false, 164), "business", [], "any", false, false, false, 164), "whatsapp", [], "any", false, false, false, 164), ["+" => "", " " => "", "-" => "", "(" => "", ")" => ""]), "html_attr");
            yield "\" target=\"_blank\" rel=\"noopener noreferrer\">";
            yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Chat on WhatsApp");
            yield " <span aria-hidden=\"true\">↗</span></a>
            ";
        }
        // line 166
        yield "            ";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 166, $this->source); })()), "data", [], "any", false, false, false, 166), "business", [], "any", false, false, false, 166), "email", [], "any", false, false, false, 166)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 167
            yield "              <a class=\"button button-outline\" href=\"mailto:";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 167, $this->source); })()), "data", [], "any", false, false, false, 167), "business", [], "any", false, false, false, 167), "email", [], "any", false, false, false, 167), "html_attr");
            yield "\">";
            yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Email us");
            yield " <span aria-hidden=\"true\">↗</span></a>
            ";
        }
        // line 169
        yield "          </div>
        </div>
        <div class=\"contact-location\"><span class=\"location-icon\" aria-hidden=\"true\">⌁</span><span>";
        // line 171
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("BASED IN");
        yield "<br><strong>";
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Butembo, DR Congo");
        yield "</strong><br>";
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Available online");
        yield "</span></div>
      </div>
    </section>
  </main>
  <footer>
    <div class=\"container footer-inner\">
      <a class=\"brand footer-brand\" href=\"#top\" aria-label=\"";
        // line 177
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("TrustCar Auto home");
        yield "\"><img src=\"";
        yield (string) (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 177, $this->source); })()), "language", [], "any", false, false, false, 177) == "fr")) ? ("../") : (""));
        yield "images/TrustCarAutoLogo.png\" alt=\"\" width=\"500\" height=\"500\"></a>
      <p>";
        // line 178
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("From Japan to Your Driveway.");
        yield "</p>
      <span>© ";
        // line 179
        yield (string) $this->extensions['Twig\Extension\CoreExtension']->formatDate("now", "Y");
        yield " TrustCar Auto</span>
    </div>
  </footer>
  <script>
    const mobileMenu = document.querySelector(\x27.mobile-menu\x27);
    mobileMenu.addEventListener(\x27click\x27, (event) => {
      if (event.target.closest(\x27.mobile-navigation a\x27)) mobileMenu.open = false;
    });
    mobileMenu.addEventListener(\x27keydown\x27, (event) => {
      if (event.key === \x27Escape\x27 && mobileMenu.open) {
        mobileMenu.open = false;
        mobileMenu.querySelector(\x27summary\x27).focus();
      }
    });

    function goToPage(pageNum) {
      const gallery = document.querySelector(\x27.gallery\x27);
      if (!gallery) return;
      
      const totalPages = parseInt(gallery.dataset.totalPages);
      
      if (pageNum < 1 || pageNum > totalPages) return;
      
      currentPageNum = pageNum;
      
      const cards = Array.from(gallery.querySelectorAll(\x27.vehicle-card\x27));
      
      cards.forEach((card) => {
        const cardPage = parseInt(card.dataset.page);
        card.style.display = cardPage === pageNum ? \x27block\x27 : \x27none\x27;
      });
      
      const pageButtons = document.querySelectorAll(\x27.page-btn\x27);
      pageButtons.forEach((btn) => {
        const btnPage = parseInt(btn.dataset.page);
        if (btnPage === pageNum) {
          btn.classList.add(\x27pagination-current\x27);
          btn.classList.remove(\x27pagination-link\x27);
        } else {
          btn.classList.remove(\x27pagination-current\x27);
          btn.classList.add(\x27pagination-link\x27);
        }
      });
      
      const firstBtn = document.querySelector(\x27.first-btn\x27);
      const prevBtn = document.querySelector(\x27.prev-btn\x27);
      const nextBtn = document.querySelector(\x27.next-btn\x27);
      const lastBtn = document.querySelector(\x27.last-btn\x27);
      
      if (firstBtn) firstBtn.style.pointerEvents = pageNum === 1 ? \x27none\x27 : \x27auto\x27;
      if (firstBtn) firstBtn.style.opacity = pageNum === 1 ? \x270.5\x27 : \x271\x27;
      if (prevBtn) prevBtn.style.pointerEvents = pageNum === 1 ? \x27none\x27 : \x27auto\x27;
      if (prevBtn) prevBtn.style.opacity = pageNum === 1 ? \x270.5\x27 : \x271\x27;
      if (nextBtn) nextBtn.style.pointerEvents = pageNum === totalPages ? \x27none\x27 : \x27auto\x27;
      if (nextBtn) nextBtn.style.opacity = pageNum === totalPages ? \x270.5\x27 : \x271\x27;
      if (lastBtn) lastBtn.style.pointerEvents = pageNum === totalPages ? \x27none\x27 : \x27auto\x27;
      if (lastBtn) lastBtn.style.opacity = pageNum === totalPages ? \x270.5\x27 : \x271\x27;
      
      gallery.dataset.currentPage = pageNum;
      
      window.scrollTo({ top: gallery.offsetTop - 100, behavior: \x27smooth\x27 });
    }
    
    let currentPageNum = 1;
  </script>
</body>
</html>
";
        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "home.html.twig";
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
        return array (  588 => 179,  584 => 178,  578 => 177,  565 => 171,  561 => 169,  553 => 167,  550 => 166,  542 => 164,  540 => 163,  535 => 161,  527 => 160,  523 => 159,  515 => 153,  507 => 151,  504 => 150,  496 => 147,  492 => 146,  489 => 145,  475 => 143,  471 => 142,  466 => 140,  462 => 139,  459 => 138,  457 => 137,  454 => 136,  428 => 133,  419 => 131,  410 => 130,  407 => 129,  404 => 128,  402 => 127,  393 => 126,  390 => 125,  373 => 124,  366 => 123,  363 => 122,  360 => 121,  357 => 120,  354 => 119,  351 => 118,  349 => 117,  344 => 115,  336 => 114,  326 => 107,  319 => 105,  313 => 104,  307 => 103,  301 => 102,  295 => 99,  287 => 98,  275 => 91,  269 => 90,  263 => 89,  256 => 85,  252 => 84,  248 => 83,  240 => 80,  236 => 79,  226 => 72,  222 => 71,  218 => 70,  208 => 63,  201 => 59,  197 => 58,  192 => 56,  184 => 55,  180 => 54,  174 => 51,  163 => 43,  159 => 42,  155 => 41,  151 => 40,  147 => 39,  141 => 36,  131 => 35,  126 => 33,  122 => 32,  118 => 31,  114 => 30,  109 => 28,  105 => 27,  97 => 22,  93 => 21,  86 => 17,  82 => 16,  78 => 15,  72 => 12,  67 => 10,  63 => 9,  57 => 6,  50 => 2,  47 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "home.html.twig", "C:\\Users\\Baraka24\\Desktop\\TrustCar\\layouts\\home.html.twig");
    }
}
