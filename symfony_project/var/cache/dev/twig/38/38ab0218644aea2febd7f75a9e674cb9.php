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

/* reset_password/request.html.twig */
class __TwigTemplate_eb136cbaf38bf06495c3b7640c600e5a extends Template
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
            'body' => [$this, 'block_body'],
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "reset_password/request.html.twig"));

        $this->parent = $this->load("base.html.twig", 1);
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

        yield "Mot de passe oublié — Chatbot Ventes";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    // line 4
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        // line 5
        yield "<div class=\"auth-shell\">
    <div class=\"auth-hero\">
        <div class=\"circuits\"></div>
        <div class=\"brand\"><span class=\"brand-mark\">⚡</span> Chatbot Ventes</div>
        <div class=\"pitch\">
            <h1>Ça arrive à tout le monde.</h1>
            <p>Indiquez votre email, nous vous envoyons un lien pour choisir un nouveau mot de passe.</p>
        </div>
        <div></div>
    </div>

    <div class=\"auth-panel\">
        <div class=\"auth-card\">
            <h2>Mot de passe oublié</h2>
            <p class=\"sub\">Vous recevrez un lien de réinitialisation par email.</p>

            ";
        // line 21
        yield (string)         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["requestForm"]) || array_key_exists("requestForm", $context) ? $context["requestForm"] : (function () { throw new RuntimeError('Variable "requestForm" does not exist.', 21, $this->source); })()), 'form_start');
        yield "
                <div class=\"field\">
                    ";
        // line 23
        yield (string) $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["requestForm"]) || array_key_exists("requestForm", $context) ? $context["requestForm"] : (function () { throw new RuntimeError('Variable "requestForm" does not exist.', 23, $this->source); })()), "email", [], "any", false, false, false, 23), 'label', ["label" => "Adresse email"]);
        yield "
                    ";
        // line 24
        yield (string) $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["requestForm"]) || array_key_exists("requestForm", $context) ? $context["requestForm"] : (function () { throw new RuntimeError('Variable "requestForm" does not exist.', 24, $this->source); })()), "email", [], "any", false, false, false, 24), 'widget', ["attr" => ["autofocus" => true]]);
        yield "
                    ";
        // line 25
        yield (string) $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["requestForm"]) || array_key_exists("requestForm", $context) ? $context["requestForm"] : (function () { throw new RuntimeError('Variable "requestForm" does not exist.', 25, $this->source); })()), "email", [], "any", false, false, false, 25), 'errors');
        yield "
                </div>
                <button class=\"btn-primary\" type=\"submit\">Envoyer le lien</button>
            ";
        // line 28
        yield (string)         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["requestForm"]) || array_key_exists("requestForm", $context) ? $context["requestForm"] : (function () { throw new RuntimeError('Variable "requestForm" does not exist.', 28, $this->source); })()), 'form_end');
        yield "

            <div class=\"auth-links\">
                <a href=\"";
        // line 31
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_login");
        yield "\">← Retour à la connexion</a>
            </div>
        </div>
    </div>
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
        return "reset_password/request.html.twig";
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
        return array (  129 => 31,  123 => 28,  117 => 25,  113 => 24,  109 => 23,  104 => 21,  86 => 5,  76 => 4,  59 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}
{% block title %}Mot de passe oublié — Chatbot Ventes{% endblock %}

{% block body %}
<div class=\"auth-shell\">
    <div class=\"auth-hero\">
        <div class=\"circuits\"></div>
        <div class=\"brand\"><span class=\"brand-mark\">⚡</span> Chatbot Ventes</div>
        <div class=\"pitch\">
            <h1>Ça arrive à tout le monde.</h1>
            <p>Indiquez votre email, nous vous envoyons un lien pour choisir un nouveau mot de passe.</p>
        </div>
        <div></div>
    </div>

    <div class=\"auth-panel\">
        <div class=\"auth-card\">
            <h2>Mot de passe oublié</h2>
            <p class=\"sub\">Vous recevrez un lien de réinitialisation par email.</p>

            {{ form_start(requestForm) }}
                <div class=\"field\">
                    {{ form_label(requestForm.email, \x27Adresse email\x27) }}
                    {{ form_widget(requestForm.email, {\x27attr\x27: {\x27autofocus\x27: true}}) }}
                    {{ form_errors(requestForm.email) }}
                </div>
                <button class=\"btn-primary\" type=\"submit\">Envoyer le lien</button>
            {{ form_end(requestForm) }}

            <div class=\"auth-links\">
                <a href=\"{{ path(\x27app_login\x27) }}\">← Retour à la connexion</a>
            </div>
        </div>
    </div>
</div>
{% endblock %}
", "reset_password/request.html.twig", "C:\\Users\\21693\\optimisation_ventes\\symfony_project\\templates\\reset_password\\request.html.twig");
    }
}
