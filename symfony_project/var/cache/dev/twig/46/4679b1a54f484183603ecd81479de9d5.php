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

/* recommandation/index.html.twig */
class __TwigTemplate_6610ff12595c379e9fbc7dfe4300360e extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "recommandation/index.html.twig"));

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

        yield "Recommandé pour vous — Chatbot Ventes";
        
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
    <h1>✨ Recommandé pour vous</h1>
</div>

";
        // line 9
        if ( !(($tmp = (isset($context["available"]) || array_key_exists("available", $context) ? $context["available"] : (function () { throw new RuntimeError('Variable "available" does not exist.', 9, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 10
            yield "<div class=\"sentiment-page\">
    <div class=\"sentiment-empty\">
        <div class=\"glyph\">🤖💤</div>
        <p><b>Les recommandations ne sont pas disponibles pour le moment.</b></p>
        <p style=\"font-size:13px; max-width:420px; margin:8px auto 0;\">";
            // line 14
            yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["reason"]) || array_key_exists("reason", $context) ? $context["reason"] : (function () { throw new RuntimeError('Variable "reason" does not exist.', 14, $this->source); })()), "html", null, true);
            yield "</p>
    </div>
</div>
";
        } else {
            // line 18
            yield "<div class=\"sentiment-page\">

    ";
            // line 20
            if ((($tmp = (isset($context["personnalise"]) || array_key_exists("personnalise", $context) ? $context["personnalise"] : (function () { throw new RuntimeError('Variable "personnalise" does not exist.', 20, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 21
                yield "        <p style=\"font-size:13px; color:var(--text-muted); margin-bottom:24px;\">
            Basé sur vos ";
                // line 22
                yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["nombreAvisDeposes"]) || array_key_exists("nombreAvisDeposes", $context) ? $context["nombreAvisDeposes"] : (function () { throw new RuntimeError('Variable "nombreAvisDeposes" does not exist.', 22, $this->source); })()), "html", null, true);
                yield " avis déposé";
                yield (string) ((((isset($context["nombreAvisDeposes"]) || array_key_exists("nombreAvisDeposes", $context) ? $context["nombreAvisDeposes"] : (function () { throw new RuntimeError('Variable "nombreAvisDeposes" does not exist.', 22, $this->source); })()) > 1)) ? ("s") : (""));
                yield ".
            Plus vous laissez d\x27avis, plus vos recommandations s\x27affinent et se diversifient.
        </p>
    ";
            } else {
                // line 26
                yield "        <div class=\"alert\" style=\"background:rgba(91,95,239,0.1); border:1px solid rgba(91,95,239,0.3); color:var(--indigo-soft);\">
            💡 Vous n\x27avez pas encore laissé d\x27avis — voici en attendant nos produits les mieux notés.
            <a href=\"";
                // line 28
                yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_avis_nouveau");
                yield "\" style=\"color:var(--amber); font-weight:600;\">Laissez votre premier avis</a>
            pour des recommandations personnalisées.
        </div>
    ";
            }
            // line 32
            yield "
    <div class=\"reco-grid\">
        ";
            // line 34
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["recommandations"]) || array_key_exists("recommandations", $context) ? $context["recommandations"] : (function () { throw new RuntimeError('Variable "recommandations" does not exist.', 34, $this->source); })()));
            $context['_iterated'] = false;
            foreach ($context['_seq'] as $context["_key"] => $context["p"]) {
                // line 35
                yield "            <div class=\"reco-card\">
                <div class=\"reco-card-top\">
                    <span class=\"reco-category\">";
                // line 37
                yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["p"], "Catégorie", [], "any", false, false, false, 37), "html", null, true);
                yield "</span>
                    ";
                // line 38
                if (CoreExtension::getAttribute($this->env, $this->source, $context["p"], "score_final", [], "any", true, true, false, 38)) {
                    // line 39
                    yield "                        <span class=\"reco-score\" title=\"Score de recommandation global\">";
                    yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::round((CoreExtension::getAttribute($this->env, $this->source, $context["p"], "score_final", [], "any", false, false, false, 39) * 100)), "html", null, true);
                    yield "%</span>
                    ";
                }
                // line 41
                yield "                </div>
                <div class=\"reco-name\">";
                // line 42
                yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["p"], "Nom_Produit", [], "any", false, false, false, 42), "html", null, true);
                yield "</div>
                ";
                // line 43
                $context["prixKey"] = ((CoreExtension::getAttribute($this->env, $this->source, $context["p"], "Prix_EUR", [], "array", true, true, false, 43)) ? ("Prix_EUR") : ("Prix"));
                // line 44
                yield "                <div class=\"reco-price\">";
                yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, $context["p"], (isset($context["prixKey"]) || array_key_exists("prixKey", $context) ? $context["prixKey"] : (function () { throw new RuntimeError('Variable "prixKey" does not exist.', 44, $this->source); })()), [], "array", false, false, false, 44), 2, ",", " "), "html", null, true);
                yield " €</div>

                <div class=\"reco-meta\">
                    ";
                // line 47
                if (CoreExtension::getAttribute($this->env, $this->source, $context["p"], "similarite", [], "any", true, true, false, 47)) {
                    // line 48
                    yield "                        <span title=\"Ressemblance avec vos avis\">🎯 ";
                    yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::round((CoreExtension::getAttribute($this->env, $this->source, $context["p"], "similarite", [], "any", false, false, false, 48) * 100)), "html", null, true);
                    yield "% pertinent</span>
                    ";
                }
                // line 50
                yield "                    ";
                if (CoreExtension::getAttribute($this->env, $this->source, $context["p"], "score_qualite", [], "any", true, true, false, 50)) {
                    // line 51
                    yield "                        <span title=\"Note fiable (tient compte du nombre d\x27avis)\">⭐ ";
                    yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::round((CoreExtension::getAttribute($this->env, $this->source, $context["p"], "score_qualite", [], "any", false, false, false, 51) * 5), 1), "html", null, true);
                    yield "/5</span>
                    ";
                }
                // line 53
                yield "                    ";
                if (CoreExtension::getAttribute($this->env, $this->source, $context["p"], "score_sentiment", [], "any", true, true, false, 53)) {
                    // line 54
                    yield "                        <span title=\"Ton des commentaires clients\">
                            ";
                    // line 55
                    yield (string) (((CoreExtension::getAttribute($this->env, $this->source, $context["p"], "score_sentiment", [], "any", false, false, false, 55) >= 0.6)) ? ("😊") : ((((CoreExtension::getAttribute($this->env, $this->source, $context["p"], "score_sentiment", [], "any", false, false, false, 55) <= 0.4)) ? ("😕") : ("😐"))));
                    yield "
                            ";
                    // line 56
                    yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::round((CoreExtension::getAttribute($this->env, $this->source, $context["p"], "score_sentiment", [], "any", false, false, false, 56) * 100)), "html", null, true);
                    yield "% positif
                        </span>
                    ";
                }
                // line 59
                yield "                </div>
            </div>
        ";
                $context['_iterated'] = true;
            }
            // line 61
            if (!$context['_iterated']) {
                // line 62
                yield "            <p style=\"color:var(--text-muted);\">Aucune recommandation disponible pour le moment.</p>
        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['p'], $context['_parent'], $context['_iterated']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
            // line 64
            yield "    </div>

</div>
";
        }
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "recommandation/index.html.twig";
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
        return array (  226 => 64,  218 => 62,  216 => 61,  210 => 59,  204 => 56,  200 => 55,  197 => 54,  194 => 53,  188 => 51,  185 => 50,  179 => 48,  177 => 47,  170 => 44,  168 => 43,  164 => 42,  161 => 41,  155 => 39,  153 => 38,  149 => 37,  145 => 35,  140 => 34,  136 => 32,  129 => 28,  125 => 26,  116 => 22,  113 => 21,  111 => 20,  107 => 18,  100 => 14,  94 => 10,  92 => 9,  86 => 5,  76 => 4,  59 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27shared/_app_base.html.twig\x27 %}
{% block title %}Recommandé pour vous — Chatbot Ventes{% endblock %}

{% block app_content %}
<div class=\"app-topbar\">
    <h1>✨ Recommandé pour vous</h1>
</div>

{% if not available %}
<div class=\"sentiment-page\">
    <div class=\"sentiment-empty\">
        <div class=\"glyph\">🤖💤</div>
        <p><b>Les recommandations ne sont pas disponibles pour le moment.</b></p>
        <p style=\"font-size:13px; max-width:420px; margin:8px auto 0;\">{{ reason }}</p>
    </div>
</div>
{% else %}
<div class=\"sentiment-page\">

    {% if personnalise %}
        <p style=\"font-size:13px; color:var(--text-muted); margin-bottom:24px;\">
            Basé sur vos {{ nombreAvisDeposes }} avis déposé{{ nombreAvisDeposes > 1 ? \x27s\x27 : \x27\x27 }}.
            Plus vous laissez d\x27avis, plus vos recommandations s\x27affinent et se diversifient.
        </p>
    {% else %}
        <div class=\"alert\" style=\"background:rgba(91,95,239,0.1); border:1px solid rgba(91,95,239,0.3); color:var(--indigo-soft);\">
            💡 Vous n\x27avez pas encore laissé d\x27avis — voici en attendant nos produits les mieux notés.
            <a href=\"{{ path(\x27app_avis_nouveau\x27) }}\" style=\"color:var(--amber); font-weight:600;\">Laissez votre premier avis</a>
            pour des recommandations personnalisées.
        </div>
    {% endif %}

    <div class=\"reco-grid\">
        {% for p in recommandations %}
            <div class=\"reco-card\">
                <div class=\"reco-card-top\">
                    <span class=\"reco-category\">{{ p.Catégorie }}</span>
                    {% if p.score_final is defined %}
                        <span class=\"reco-score\" title=\"Score de recommandation global\">{{ (p.score_final * 100)|round }}%</span>
                    {% endif %}
                </div>
                <div class=\"reco-name\">{{ p.Nom_Produit }}</div>
                {% set prixKey = p[\x27Prix_EUR\x27] is defined ? \x27Prix_EUR\x27 : \x27Prix\x27 %}
                <div class=\"reco-price\">{{ p[prixKey]|number_format(2, \x27,\x27, \x27 \x27) }} €</div>

                <div class=\"reco-meta\">
                    {% if p.similarite is defined %}
                        <span title=\"Ressemblance avec vos avis\">🎯 {{ (p.similarite * 100)|round }}% pertinent</span>
                    {% endif %}
                    {% if p.score_qualite is defined %}
                        <span title=\"Note fiable (tient compte du nombre d\x27avis)\">⭐ {{ (p.score_qualite * 5)|round(1) }}/5</span>
                    {% endif %}
                    {% if p.score_sentiment is defined %}
                        <span title=\"Ton des commentaires clients\">
                            {{ p.score_sentiment >= 0.6 ? \x27😊\x27 : (p.score_sentiment <= 0.4 ? \x27😕\x27 : \x27😐\x27) }}
                            {{ (p.score_sentiment * 100)|round }}% positif
                        </span>
                    {% endif %}
                </div>
            </div>
        {% else %}
            <p style=\"color:var(--text-muted);\">Aucune recommandation disponible pour le moment.</p>
        {% endfor %}
    </div>

</div>
{% endif %}
{% endblock %}", "recommandation/index.html.twig", "C:\\Users\\21693\\optimisation_ventes\\symfony_project\\templates\\recommandation\\index.html.twig");
    }
}
