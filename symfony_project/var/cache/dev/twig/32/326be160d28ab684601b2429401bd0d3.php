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

/* reset_password/check_email.html.twig */
class __TwigTemplate_4bb2cbd958e450549d9a621df4ffd458 extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "reset_password/check_email.html.twig"));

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

        yield "Vérifiez votre email — Chatbot Ventes";
        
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
        <div></div>
        <div></div>
    </div>

    <div class=\"auth-panel\">
        <div class=\"auth-card\" style=\"text-align:center;\">
            <div style=\"font-size:40px; margin-bottom:16px;\">📬</div>
            <h2>Vérifiez votre boîte mail</h2>
            <p class=\"sub\">
                Si un compte existe avec cette adresse, un email contenant un lien de réinitialisation vient d\x27être envoyé.
                Le lien expire dans ";
        // line 19
        yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["resetToken"] ?? null), "expirationMessageKey", [], "any", true, true, false, 19)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["resetToken"]) || array_key_exists("resetToken", $context) ? $context["resetToken"] : (function () { throw new RuntimeError('Variable "resetToken" does not exist.', 19, $this->source); })()), "expirationMessageKey", [], "any", false, false, false, 19), "1 heure")) : ("1 heure")), "html", null, true);
        yield ".
            </p>
            <div class=\"auth-links\">
                <a href=\"";
        // line 22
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
        return "reset_password/check_email.html.twig";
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
        return array (  108 => 22,  102 => 19,  86 => 5,  76 => 4,  59 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}
{% block title %}Vérifiez votre email — Chatbot Ventes{% endblock %}

{% block body %}
<div class=\"auth-shell\">
    <div class=\"auth-hero\">
        <div class=\"circuits\"></div>
        <div class=\"brand\"><span class=\"brand-mark\">⚡</span> Chatbot Ventes</div>
        <div></div>
        <div></div>
    </div>

    <div class=\"auth-panel\">
        <div class=\"auth-card\" style=\"text-align:center;\">
            <div style=\"font-size:40px; margin-bottom:16px;\">📬</div>
            <h2>Vérifiez votre boîte mail</h2>
            <p class=\"sub\">
                Si un compte existe avec cette adresse, un email contenant un lien de réinitialisation vient d\x27être envoyé.
                Le lien expire dans {{ resetToken.expirationMessageKey|default(\x271 heure\x27) }}.
            </p>
            <div class=\"auth-links\">
                <a href=\"{{ path(\x27app_login\x27) }}\">← Retour à la connexion</a>
            </div>
        </div>
    </div>
</div>
{% endblock %}
", "reset_password/check_email.html.twig", "C:\\Users\\21693\\optimisation_ventes\\symfony_project\\templates\\reset_password\\check_email.html.twig");
    }
}
