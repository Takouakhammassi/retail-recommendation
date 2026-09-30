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

/* dashboard/index.html.twig */
class __TwigTemplate_2cd22bdc7131b2b821deb48e136e1076 extends Template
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
            'title' => [$this, 'block_title'],
            'app_content' => [$this, 'block_app_content'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "shared/_app_base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "dashboard/index.html.twig"));

        $this->parent = $this->load("shared/_app_base.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 2
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield "Accueil — Chatbot Ventes";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    // line 4
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_app_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "app_content"));

        // line 5
        yield "<div class=\"app-topbar\">
    <h1>Bonjour ";
        // line 6
        yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 6, $this->source); })()), "user", [], "any", false, false, false, 6), "firstName", [], "any", false, false, false, 6), "html", null, true);
        yield " 👋</h1>
</div>

<div class=\"card-grid\">
    <div class=\"info-card\">
        <div class=\"k\">";
        // line 11
        yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["conversationsCount"]) || array_key_exists("conversationsCount", $context) ? $context["conversationsCount"] : (function () { throw new RuntimeError('Variable "conversationsCount" does not exist.', 11, $this->source); })()), "html", null, true);
        yield "</div>
        <div class=\"l\">Conversations avec l\x27assistant</div>
    </div>
    <div class=\"info-card\">
        <div class=\"k\">";
        // line 15
        yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["questionsCount"]) || array_key_exists("questionsCount", $context) ? $context["questionsCount"] : (function () { throw new RuntimeError('Variable "questionsCount" does not exist.', 15, $this->source); })()), "html", null, true);
        yield "</div>
        <div class=\"l\">Questions posées au total</div>
    </div>
    <div class=\"info-card\">
        <div class=\"k\">16</div>
        <div class=\"l\">Types de questions reconnues</div>
    </div>
</div>

<div style=\"padding: 0 32px 32px;\">
    <a href=\"";
        // line 25
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_chatbot");
        yield "\" class=\"btn-primary\" style=\"display:inline-block; width:auto; text-decoration:none;\">
        💬 Ouvrir l\x27assistant
    </a>
</div>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "dashboard/index.html.twig";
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
        return array (  117 => 25,  104 => 15,  97 => 11,  89 => 6,  86 => 5,  76 => 4,  59 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27shared/_app_base.html.twig\x27 %}
{% block title %}Accueil — Chatbot Ventes{% endblock %}

{% block app_content %}
<div class=\"app-topbar\">
    <h1>Bonjour {{ app.user.firstName }} 👋</h1>
</div>

<div class=\"card-grid\">
    <div class=\"info-card\">
        <div class=\"k\">{{ conversationsCount }}</div>
        <div class=\"l\">Conversations avec l\x27assistant</div>
    </div>
    <div class=\"info-card\">
        <div class=\"k\">{{ questionsCount }}</div>
        <div class=\"l\">Questions posées au total</div>
    </div>
    <div class=\"info-card\">
        <div class=\"k\">16</div>
        <div class=\"l\">Types de questions reconnues</div>
    </div>
</div>

<div style=\"padding: 0 32px 32px;\">
    <a href=\"{{ path(\x27app_chatbot\x27) }}\" class=\"btn-primary\" style=\"display:inline-block; width:auto; text-decoration:none;\">
        💬 Ouvrir l\x27assistant
    </a>
</div>
{% endblock %}
", "dashboard/index.html.twig", "C:\\Users\\21693\\optimisation_ventes\\symfony_project\\templates\\dashboard\\index.html.twig");
    }
}
