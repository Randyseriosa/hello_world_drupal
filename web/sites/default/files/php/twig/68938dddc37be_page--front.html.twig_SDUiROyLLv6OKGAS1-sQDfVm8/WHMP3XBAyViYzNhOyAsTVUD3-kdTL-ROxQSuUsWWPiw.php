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

/* themes/custom/resort_theme/templates/page--front.html.twig */
class __TwigTemplate_711d642e6d579cc6a4fbfcc1cc3cfbdd extends Template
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
            'navbar' => [$this, 'block_navbar'],
        ];
        $this->sandbox = $this->extensions[SandboxExtension::class];
        $this->checkSecurity();
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 7
        yield "
<div id=\"page-wrapper\">
  <div id=\"page\">
    <header id=\"header\" class=\"header\" role=\"banner\" aria-label=\"";
        // line 10
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(t("Site header"));
        yield "\">
      ";
        // line 11
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "header", [], "any", false, false, true, 11), "html", null, true);
        yield "
      ";
        // line 12
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "navigation", [], "any", false, false, true, 12) || CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "navigation_collapsible", [], "any", false, false, true, 12))) {
            // line 13
            yield "        ";
            yield from $this->unwrap()->yieldBlock('navbar', $context, $blocks);
            // line 43
            yield "      ";
        }
        // line 44
        yield "    </header>

    ";
        // line 47
        yield "    <section class=\"hero-banner\" style=\"background-image: url('https://images.pexels.com/photos/261102/pexels-photo-261102.jpeg?auto=compress&cs=tinysrgb&w=1920&h=1080');\">
      <div class=\"hero-content\">
        <h1 class=\"hero-title\">Paradise Awaits</h1>
        <p class=\"hero-subtitle\">Experience Luxury Beyond Imagination</p>
        <p class=\"hero-description\">
          Discover an oasis of tranquility where pristine beaches meet world-class amenities. 
          Our resort offers an unforgettable escape in one of the world's most beautiful destinations.
        </p>
        <div class=\"hero-cta\">
          <a href=\"/reservations\" class=\"btn btn-primary btn-lg\">Book Your Stay</a>
          <a href=\"/about\" class=\"btn btn-secondary btn-lg\">Explore More</a>
        </div>
      </div>
      <div class=\"scroll-indicator\">
        <i class=\"fas fa-chevron-down\"></i>
        <span>Discover More</span>
      </div>
    </section>

    <div class=\"main-container ";
        // line 66
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["container"] ?? null), "html", null, true);
        yield " js-quickedit-main-content\">
      <div class=\"row\">

        ";
        // line 69
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "highlighted", [], "any", false, false, true, 69)) {
            // line 70
            yield "          <div class=\"highlighted\">";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "highlighted", [], "any", false, false, true, 70), "html", null, true);
            yield "</div>
        ";
        }
        // line 72
        yield "
        ";
        // line 73
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "sidebar_first", [], "any", false, false, true, 73)) {
            // line 74
            yield "          <aside class=\"col-sm-3\" role=\"complementary\">
            ";
            // line 75
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "sidebar_first", [], "any", false, false, true, 75), "html", null, true);
            yield "
          </aside>
        ";
        }
        // line 78
        yield "
        <main";
        // line 79
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["content_attributes"] ?? null), "addClass", ["main-content", ("col-sm-" . ($context["main_content_width"] ?? null))], "method", false, false, true, 79), "html", null, true);
        yield " id=\"main\" role=\"main\">
          <a id=\"main-content\" tabindex=\"-1\"></a>
          ";
        // line 81
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "content", [], "any", false, false, true, 81), "html", null, true);
        yield "
        </main>

        ";
        // line 84
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "sidebar_second", [], "any", false, false, true, 84)) {
            // line 85
            yield "          <aside class=\"col-sm-3\" role=\"complementary\">
            ";
            // line 86
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "sidebar_second", [], "any", false, false, true, 86), "html", null, true);
            yield "
          </aside>
        ";
        }
        // line 89
        yield "
      </div>
    </div>

    ";
        // line 93
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "footer", [], "any", false, false, true, 93)) {
            // line 94
            yield "      <footer class=\"footer ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["container"] ?? null), "html", null, true);
            yield "\" role=\"contentinfo\">
        ";
            // line 95
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "footer", [], "any", false, false, true, 95), "html", null, true);
            yield "
      </footer>
    ";
        }
        // line 98
        yield "
  </div>
</div>";
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["page", "container", "content_attributes", "main_content_width", "theme", "navbar_attributes"]);        yield from [];
    }

    // line 13
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_navbar(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 14
        yield "          ";
        // line 15
        $context["navbar_classes"] = ["navbar", ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,         // line 17
($context["theme"] ?? null), "settings", [], "any", false, false, true, 17), "navbar_inverse", [], "any", false, false, true, 17)) ? ("navbar-inverse") : ("navbar-default")), ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,         // line 18
($context["theme"] ?? null), "settings", [], "any", false, false, true, 18), "navbar_position", [], "any", false, false, true, 18)) ? (("navbar-" . \Drupal\Component\Utility\Html::getClass(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["theme"] ?? null), "settings", [], "any", false, false, true, 18), "navbar_position", [], "any", false, false, true, 18)))) : (($context["container"] ?? null)))];
        // line 21
        yield "          <nav";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["navbar_attributes"] ?? null), "addClass", [($context["navbar_classes"] ?? null)], "method", false, false, true, 21), "html", null, true);
        yield " id=\"navbar\" role=\"navigation\" aria-labelledby=\"navbar-toggle\">
            <div class=\"";
        // line 22
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["container"] ?? null), "html", null, true);
        yield "\">
              <div class=\"navbar-header\">
                ";
        // line 24
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "navigation", [], "any", false, false, true, 24), "html", null, true);
        yield "
                ";
        // line 25
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "navigation_collapsible", [], "any", false, false, true, 25)) {
            // line 26
            yield "                  <button type=\"button\" class=\"navbar-toggle\" data-toggle=\"collapse\" data-target=\"#navbar-collapse\" aria-expanded=\"false\" aria-controls=\"navbar-collapse\" aria-label=\"Toggle navigation\">
                    <span class=\"sr-only\">";
            // line 27
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(t("Toggle navigation"));
            yield "</span>
                    <span class=\"icon-bar\"></span>
                    <span class=\"icon-bar\"></span>
                    <span class=\"icon-bar\"></span>
                  </button>
                ";
        }
        // line 33
        yield "              </div>

              ";
        // line 35
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "navigation_collapsible", [], "any", false, false, true, 35)) {
            // line 36
            yield "                <div id=\"navbar-collapse\" class=\"navbar-collapse collapse\">
                  ";
            // line 37
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "navigation_collapsible", [], "any", false, false, true, 37), "html", null, true);
            yield "
                </div>
              ";
        }
        // line 40
        yield "            </div>
          </nav>
        ";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "themes/custom/resort_theme/templates/page--front.html.twig";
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
        return array (  227 => 40,  221 => 37,  218 => 36,  216 => 35,  212 => 33,  203 => 27,  200 => 26,  198 => 25,  194 => 24,  189 => 22,  184 => 21,  182 => 18,  181 => 17,  180 => 15,  178 => 14,  171 => 13,  163 => 98,  157 => 95,  152 => 94,  150 => 93,  144 => 89,  138 => 86,  135 => 85,  133 => 84,  127 => 81,  122 => 79,  119 => 78,  113 => 75,  110 => 74,  108 => 73,  105 => 72,  99 => 70,  97 => 69,  91 => 66,  70 => 47,  66 => 44,  63 => 43,  60 => 13,  58 => 12,  54 => 11,  50 => 10,  45 => 7,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "themes/custom/resort_theme/templates/page--front.html.twig", "C:\\Users\\smaya\\Downloads\\Drupal assignment\\hello_world_drupal\\web\\themes\\custom\\resort_theme\\templates\\page--front.html.twig");
    }
    
    public function checkSecurity()
    {
        static $tags = ["if" => 12, "block" => 13, "set" => 15];
        static $filters = ["t" => 10, "escape" => 11, "clean_class" => 18];
        static $functions = [];

        try {
            $this->sandbox->checkSecurity(
                ['if', 'block', 'set'],
                ['t', 'escape', 'clean_class'],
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
