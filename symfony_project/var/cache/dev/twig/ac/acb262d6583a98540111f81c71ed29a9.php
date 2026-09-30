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

/* security/login.html.twig */
class __TwigTemplate_00ea17243f3dbdeb91863c99fa5900b0 extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "security/login.html.twig"));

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

        yield "Connexion — Chatbot Ventes";
        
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
        <div class=\"brand\">
            <span class=\"brand-mark\">⚡</span> Chatbot Ventes
        </div>
        <div class=\"pitch\">
            <h1>Votre assistant pour piloter les ventes, en une conversation.</h1>
            <p>Prix, meilleurs produits, magasins les plus performants, promotions en cours — posez la question, obtenez la réponse.</p>
            <div class=\"stat-row\">
                <div class=\"stat\"><b>14</b><span>Catégories de questions</span></div>
                <div class=\"stat\"><b>&lt;1s</b><span>Temps de réponse moyen</span></div>
                <div class=\"stat\"><b>24/7</b><span>Disponibilité</span></div>
            </div>
        </div>
        <div></div>
    </div>

    <div class=\"auth-panel\">
        <div class=\"auth-card\">
            <h2>Content de vous revoir</h2>
            <p class=\"sub\">Connectez-vous pour accéder à votre assistant.</p>

            ";
        // line 28
        if ((($tmp = (isset($context["error"]) || array_key_exists("error", $context) ? $context["error"] : (function () { throw new RuntimeError('Variable "error" does not exist.', 28, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 29
            yield "                <div class=\"alert alert-error\">";
            yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, (isset($context["error"]) || array_key_exists("error", $context) ? $context["error"] : (function () { throw new RuntimeError('Variable "error" does not exist.', 29, $this->source); })()), "messageKey", [], "any", false, false, false, 29), CoreExtension::getAttribute($this->env, $this->source, (isset($context["error"]) || array_key_exists("error", $context) ? $context["error"] : (function () { throw new RuntimeError('Variable "error" does not exist.', 29, $this->source); })()), "messageData", [], "any", false, false, false, 29), "security"), "html", null, true);
            yield "</div>
            ";
        }
        // line 31
        yield "
            <form method=\"post\">
                <div class=\"field\">
                    <label for=\"username\">Adresse email</label>
                    <input type=\"email\" value=\"";
        // line 35
        yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["last_username"]) || array_key_exists("last_username", $context) ? $context["last_username"] : (function () { throw new RuntimeError('Variable "last_username" does not exist.', 35, $this->source); })()), "html", null, true);
        yield "\" name=\"_username\" id=\"username\" autocomplete=\"email\" required autofocus>
                </div>
                <div class=\"field\">
                    <label for=\"password\">Mot de passe</label>
                    <input type=\"password\" name=\"_password\" id=\"password\" autocomplete=\"current-password\" required>
                </div>

                <input type=\"hidden\" name=\"_csrf_token\" value=\"";
        // line 42
        yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken("authenticate"), "html", null, true);
        yield "\">

                <button class=\"btn-primary\" type=\"submit\">Se connecter</button>
            </form>

            <div class=\"auth-links\">
                <a href=\"";
        // line 48
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_forgot_password_request");
        yield "\">Mot de passe oublié ?</a>
            </div>
            <div class=\"auth-links\">
                Pas encore de compte ? <a href=\"";
        // line 51
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_register");
        yield "\">Créer un compte</a>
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
        return "security/login.html.twig";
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
        return array (  150 => 51,  144 => 48,  135 => 42,  125 => 35,  119 => 31,  113 => 29,  111 => 28,  86 => 5,  76 => 4,  59 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}
{% block title %}Connexion — Chatbot Ventes{% endblock %}

{% block body %}
<div class=\"auth-shell\">
    <div class=\"auth-hero\">
        <div class=\"circuits\"></div>
        <div class=\"brand\">
            <span class=\"brand-mark\">⚡</span> Chatbot Ventes
        </div>
        <div class=\"pitch\">
            <h1>Votre assistant pour piloter les ventes, en une conversation.</h1>
            <p>Prix, meilleurs produits, magasins les plus performants, promotions en cours — posez la question, obtenez la réponse.</p>
            <div class=\"stat-row\">
                <div class=\"stat\"><b>14</b><span>Catégories de questions</span></div>
                <div class=\"stat\"><b>&lt;1s</b><span>Temps de réponse moyen</span></div>
                <div class=\"stat\"><b>24/7</b><span>Disponibilité</span></div>
            </div>
        </div>
        <div></div>
    </div>

    <div class=\"auth-panel\">
        <div class=\"auth-card\">
            <h2>Content de vous revoir</h2>
            <p class=\"sub\">Connectez-vous pour accéder à votre assistant.</p>

            {% if error %}
                <div class=\"alert alert-error\">{{ error.messageKey|trans(error.messageData, \x27security\x27) }}</div>
            {% endif %}

            <form method=\"post\">
                <div class=\"field\">
                    <label for=\"username\">Adresse email</label>
                    <input type=\"email\" value=\"{{ last_username }}\" name=\"_username\" id=\"username\" autocomplete=\"email\" required autofocus>
                </div>
                <div class=\"field\">
                    <label for=\"password\">Mot de passe</label>
                    <input type=\"password\" name=\"_password\" id=\"password\" autocomplete=\"current-password\" required>
                </div>

                <input type=\"hidden\" name=\"_csrf_token\" value=\"{{ csrf_token(\x27authenticate\x27) }}\">

                <button class=\"btn-primary\" type=\"submit\">Se connecter</button>
            </form>

            <div class=\"auth-links\">
                <a href=\"{{ path(\x27app_forgot_password_request\x27) }}\">Mot de passe oublié ?</a>
            </div>
            <div class=\"auth-links\">
                Pas encore de compte ? <a href=\"{{ path(\x27app_register\x27) }}\">Créer un compte</a>
            </div>
        </div>
    </div>
</div>
{% endblock %}
", "security/login.html.twig", "C:\\Users\\21693\\optimisation_ventes\\symfony_project\\templates\\security\\login.html.twig");
    }
}
