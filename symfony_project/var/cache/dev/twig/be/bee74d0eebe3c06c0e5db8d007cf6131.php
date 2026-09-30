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
use Twig\Sandbox\SecurityNotAllowedTestError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* shared/_app_base.html.twig */
class __TwigTemplate_66c93d3a5370ac892c840ee1e6191a29 extends Template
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

        $this->blocks = [
            'body' => [$this, 'block_body'],
            'app_content' => [$this, 'block_app_content'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "shared/_app_base.html.twig"));

        $this->parent = $this->load("base.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        // line 4
        yield "<div class=\"app-shell\">
    <aside class=\"app-sidebar\">
        <div class=\"brand\">
            <span class=\"brand-mark\">⚡</span> Chatbot Ventes
        </div>

        <a href=\"";
        // line 10
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_dashboard");
        yield "\" class=\"nav-item ";
        yield (string) (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 10, $this->source); })()), "request", [], "any", false, false, false, 10), "attributes", [], "any", false, false, false, 10), "get", ["_route"], "method", false, false, false, 10) == "app_dashboard")) ? ("active") : (""));
        yield "\">
            <span>🏠</span> Accueil
        </a>
        <a href=\"";
        // line 13
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_chatbot");
        yield "\" class=\"nav-item ";
        yield (string) ((CoreExtension::inFilter(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 13, $this->source); })()), "request", [], "any", false, false, false, 13), "attributes", [], "any", false, false, false, 13), "get", ["_route"], "method", false, false, false, 13), ["app_chatbot", "app_chatbot_conversation"])) ? ("active") : (""));
        yield "\">
            <span>💬</span> Assistant
        </a>
        <a href=\"";
        // line 16
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_avis_clients");
        yield "\" class=\"nav-item ";
        yield (string) (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 16, $this->source); })()), "request", [], "any", false, false, false, 16), "attributes", [], "any", false, false, false, 16), "get", ["_route"], "method", false, false, false, 16) == "app_avis_clients")) ? ("active") : (""));
        yield "\">
            <span>⭐</span> Avis Clients
        </a>

        <a href=\"";
        // line 20
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_recommandations");
        yield "\" class=\"nav-item ";
        yield (string) (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 20, $this->source); })()), "request", [], "any", false, false, false, 20), "attributes", [], "any", false, false, false, 20), "get", ["_route"], "method", false, false, false, 20) == "app_recommandations")) ? ("active") : (""));
        yield "\">
            <span>✨</span> Recommandé pour vous
        </a>

        <div class=\"nav-divider\"></div>

        <a href=\"";
        // line 26
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("edit_profile");
        yield "\" class=\"nav-item ";
        yield (string) (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 26, $this->source); })()), "request", [], "any", false, false, false, 26), "attributes", [], "any", false, false, false, 26), "get", ["_route"], "method", false, false, false, 26) == "edit_profile")) ? ("active") : (""));
        yield "\">
            <span>👤</span> Mon profil
        </a>

        <div class=\"spacer\"></div>

        <div class=\"user-chip\">
            <div class=\"avatar\">";
        // line 33
        yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 33, $this->source); })()), "user", [], "any", false, false, false, 33), "initials", [], "any", false, false, false, 33), "html", null, true);
        yield "</div>
            <div style=\"flex:1; min-width:0;\">
                <div style=\"font-weight:500; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;\">";
        // line 35
        yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 35, $this->source); })()), "user", [], "any", false, false, false, 35), "fullName", [], "any", false, false, false, 35), "html", null, true);
        yield "</div>
                <a href=\"";
        // line 36
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_logout");
        yield "\" style=\"font-size:12px; color:var(--text-muted);\">Se déconnecter</a>
            </div>
        </div>
    </aside>

    <main class=\"app-main\">
        ";
        // line 42
        yield from $this->unwrap()->yieldBlock('app_content', $context, $blocks);
        // line 43
        yield "    </main>
</div>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    // line 42
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_app_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "app_content"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "shared/_app_base.html.twig";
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
        return array (  155 => 42,  145 => 43,  143 => 42,  134 => 36,  130 => 35,  125 => 33,  113 => 26,  102 => 20,  93 => 16,  85 => 13,  77 => 10,  69 => 4,  59 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}

{% block body %}
<div class=\"app-shell\">
    <aside class=\"app-sidebar\">
        <div class=\"brand\">
            <span class=\"brand-mark\">⚡</span> Chatbot Ventes
        </div>

        <a href=\"{{ path(\x27app_dashboard\x27) }}\" class=\"nav-item {{ app.request.attributes.get(\x27_route\x27) == \x27app_dashboard\x27 ? \x27active\x27 : \x27\x27 }}\">
            <span>🏠</span> Accueil
        </a>
        <a href=\"{{ path(\x27app_chatbot\x27) }}\" class=\"nav-item {{ app.request.attributes.get(\x27_route\x27) in [\x27app_chatbot\x27, \x27app_chatbot_conversation\x27] ? \x27active\x27 : \x27\x27 }}\">
            <span>💬</span> Assistant
        </a>
        <a href=\"{{ path(\x27app_avis_clients\x27) }}\" class=\"nav-item {{ app.request.attributes.get(\x27_route\x27) == \x27app_avis_clients\x27 ? \x27active\x27 : \x27\x27 }}\">
            <span>⭐</span> Avis Clients
        </a>

        <a href=\"{{ path(\x27app_recommandations\x27) }}\" class=\"nav-item {{ app.request.attributes.get(\x27_route\x27) == \x27app_recommandations\x27 ? \x27active\x27 : \x27\x27 }}\">
            <span>✨</span> Recommandé pour vous
        </a>

        <div class=\"nav-divider\"></div>

        <a href=\"{{ path(\x27edit_profile\x27) }}\" class=\"nav-item {{ app.request.attributes.get(\x27_route\x27) == \x27edit_profile\x27 ? \x27active\x27 : \x27\x27 }}\">
            <span>👤</span> Mon profil
        </a>

        <div class=\"spacer\"></div>

        <div class=\"user-chip\">
            <div class=\"avatar\">{{ app.user.initials }}</div>
            <div style=\"flex:1; min-width:0;\">
                <div style=\"font-weight:500; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;\">{{ app.user.fullName }}</div>
                <a href=\"{{ path(\x27app_logout\x27) }}\" style=\"font-size:12px; color:var(--text-muted);\">Se déconnecter</a>
            </div>
        </div>
    </aside>

    <main class=\"app-main\">
        {% block app_content %}{% endblock %}
    </main>
</div>
{% endblock %}
", "shared/_app_base.html.twig", "C:\\Users\\21693\\optimisation_ventes\\symfony_project\\templates\\shared\\_app_base.html.twig");
    }
}
