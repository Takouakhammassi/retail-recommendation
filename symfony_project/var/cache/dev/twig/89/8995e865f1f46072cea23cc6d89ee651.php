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

/* avis/nouveau.html.twig */
class __TwigTemplate_575d09840cff9f9d92f24a4ba3a8cb28 extends Template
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
            'javascripts' => [$this, 'block_javascripts'],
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "avis/nouveau.html.twig"));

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

        yield "Laisser un avis — Chatbot Ventes";
        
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
    <h1>✍️ Laisser un avis</h1>
</div>

<div class=\"sentiment-page\" style=\"max-width: 560px;\">
    ";
        // line 10
        if ( !(($tmp = (isset($context["produitsDisponibles"]) || array_key_exists("produitsDisponibles", $context) ? $context["produitsDisponibles"] : (function () { throw new RuntimeError('Variable "produitsDisponibles" does not exist.', 10, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 11
            yield "        <div class=\"alert alert-error\">
            Impossible de récupérer la liste des produits (le service Flask est peut-être hors ligne).
            Réessayez dans un instant.
        </div>
    ";
        }
        // line 16
        yield "
    <form method=\"post\" action=\"";
        // line 17
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_avis_creer");
        yield "\">
        <div class=\"field\">
            <label for=\"produit_search\">Produit concerné</label>
            <input type=\"text\" id=\"produit_search\" list=\"produits-list\" placeholder=\"Tapez pour rechercher...\" autocomplete=\"off\" required>
            <datalist id=\"produits-list\">
                ";
        // line 22
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["produits"]) || array_key_exists("produits", $context) ? $context["produits"] : (function () { throw new RuntimeError('Variable "produits" does not exist.', 22, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["p"]) {
            // line 23
            yield "                    <option data-id=\"";
            yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["p"], "id", [], "any", false, false, false, 23), "html", null, true);
            yield "\" data-categorie=\"";
            yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["p"], "categorie", [], "any", false, false, false, 23), "html", null, true);
            yield "\" value=\"";
            yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["p"], "nom", [], "any", false, false, false, 23), "html", null, true);
            yield "\">";
            yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["p"], "categorie", [], "any", false, false, false, 23), "html", null, true);
            yield "</option>
                ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['p'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 25
        yield "            </datalist>
            <input type=\"hidden\" name=\"produit_id\" id=\"produit_id\">
            <input type=\"hidden\" name=\"produit_nom\" id=\"produit_nom\">
            <input type=\"hidden\" name=\"categorie\" id=\"categorie\">
        </div>

        <div class=\"field\">
            <label>Votre note</label>
            <div class=\"star-rating\">
                ";
        // line 34
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable([5, 4, 3, 2, 1]);
        foreach ($context['_seq'] as $context["_key"] => $context["i"]) {
            // line 35
            yield "                    <input type=\"radio\" id=\"star";
            yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["i"], "html", null, true);
            yield "\" name=\"note\" value=\"";
            yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["i"], "html", null, true);
            yield "\" ";
            yield (string) ((($context["i"] == 5)) ? ("checked") : (""));
            yield ">
                    <label for=\"star";
            // line 36
            yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["i"], "html", null, true);
            yield "\" title=\"";
            yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["i"], "html", null, true);
            yield " étoile";
            yield (string) ((($context["i"] > 1)) ? ("s") : (""));
            yield "\">★</label>
                ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['i'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 38
        yield "            </div>
        </div>

        <div class=\"field\">
            <label for=\"commentaire\">Votre commentaire</label>
            <textarea name=\"commentaire\" id=\"commentaire\" rows=\"4\" placeholder=\"Qu\x27avez-vous pensé de ce produit ?\" required minlength=\"5\" style=\"width:100%; padding:12px 14px; background:var(--ink-700); border:1px solid var(--border); border-radius:var(--radius-sm); color:var(--text-primary); font-family:inherit; font-size:14px; resize:vertical;\"></textarea>
        </div>

        <button class=\"btn-primary\" type=\"submit\" style=\"width:auto; padding:12px 28px;\">Publier mon avis</button>
    </form>

    <p style=\"font-size:12.5px; color:var(--text-muted); margin-top:16px;\">
        Votre commentaire est analysé automatiquement (positif/neutre/négatif) et apparaît immédiatement
        dans le tableau de bord \"Avis Clients\".
    </p>
</div>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    // line 56
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_javascripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        // line 57
        yield "<script>
    // Relie le champ de recherche texte (datalist) aux champs cachés id/nom/catégorie
    const search = document.getElementById(\x27produit_search\x27);
    const options = document.getElementById(\x27produits-list\x27).options;

    search.addEventListener(\x27input\x27, () => {
        for (const opt of options) {
            if (opt.value === search.value) {
                document.getElementById(\x27produit_id\x27).value = opt.dataset.id;
                document.getElementById(\x27produit_nom\x27).value = opt.value;
                document.getElementById(\x27categorie\x27).value = opt.dataset.categorie;
                return;
            }
        }
        document.getElementById(\x27produit_id\x27).value = \x27\x27;
    });

    document.querySelector(\x27form\x27).addEventListener(\x27submit\x27, (e) => {
        if (!document.getElementById(\x27produit_id\x27).value) {
            e.preventDefault();
            alert(\x27Merci de choisir un produit dans la liste proposée (tapez puis sélectionnez une suggestion).\x27);
            search.focus();
        }
    });
</script>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "avis/nouveau.html.twig";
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
        return array (  205 => 57,  195 => 56,  171 => 38,  158 => 36,  149 => 35,  145 => 34,  134 => 25,  118 => 23,  114 => 22,  106 => 17,  103 => 16,  96 => 11,  94 => 10,  87 => 5,  77 => 4,  60 => 2,  43 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27shared/_app_base.html.twig\x27 %}
{% block title %}Laisser un avis — Chatbot Ventes{% endblock %}

{% block app_content %}
<div class=\"app-topbar\">
    <h1>✍️ Laisser un avis</h1>
</div>

<div class=\"sentiment-page\" style=\"max-width: 560px;\">
    {% if not produitsDisponibles %}
        <div class=\"alert alert-error\">
            Impossible de récupérer la liste des produits (le service Flask est peut-être hors ligne).
            Réessayez dans un instant.
        </div>
    {% endif %}

    <form method=\"post\" action=\"{{ path(\x27app_avis_creer\x27) }}\">
        <div class=\"field\">
            <label for=\"produit_search\">Produit concerné</label>
            <input type=\"text\" id=\"produit_search\" list=\"produits-list\" placeholder=\"Tapez pour rechercher...\" autocomplete=\"off\" required>
            <datalist id=\"produits-list\">
                {% for p in produits %}
                    <option data-id=\"{{ p.id }}\" data-categorie=\"{{ p.categorie }}\" value=\"{{ p.nom }}\">{{ p.categorie }}</option>
                {% endfor %}
            </datalist>
            <input type=\"hidden\" name=\"produit_id\" id=\"produit_id\">
            <input type=\"hidden\" name=\"produit_nom\" id=\"produit_nom\">
            <input type=\"hidden\" name=\"categorie\" id=\"categorie\">
        </div>

        <div class=\"field\">
            <label>Votre note</label>
            <div class=\"star-rating\">
                {% for i in [5, 4, 3, 2, 1] %}
                    <input type=\"radio\" id=\"star{{ i }}\" name=\"note\" value=\"{{ i }}\" {{ i == 5 ? \x27checked\x27 : \x27\x27 }}>
                    <label for=\"star{{ i }}\" title=\"{{ i }} étoile{{ i > 1 ? \x27s\x27 : \x27\x27 }}\">★</label>
                {% endfor %}
            </div>
        </div>

        <div class=\"field\">
            <label for=\"commentaire\">Votre commentaire</label>
            <textarea name=\"commentaire\" id=\"commentaire\" rows=\"4\" placeholder=\"Qu\x27avez-vous pensé de ce produit ?\" required minlength=\"5\" style=\"width:100%; padding:12px 14px; background:var(--ink-700); border:1px solid var(--border); border-radius:var(--radius-sm); color:var(--text-primary); font-family:inherit; font-size:14px; resize:vertical;\"></textarea>
        </div>

        <button class=\"btn-primary\" type=\"submit\" style=\"width:auto; padding:12px 28px;\">Publier mon avis</button>
    </form>

    <p style=\"font-size:12.5px; color:var(--text-muted); margin-top:16px;\">
        Votre commentaire est analysé automatiquement (positif/neutre/négatif) et apparaît immédiatement
        dans le tableau de bord \"Avis Clients\".
    </p>
</div>
{% endblock %}

{% block javascripts %}
<script>
    // Relie le champ de recherche texte (datalist) aux champs cachés id/nom/catégorie
    const search = document.getElementById(\x27produit_search\x27);
    const options = document.getElementById(\x27produits-list\x27).options;

    search.addEventListener(\x27input\x27, () => {
        for (const opt of options) {
            if (opt.value === search.value) {
                document.getElementById(\x27produit_id\x27).value = opt.dataset.id;
                document.getElementById(\x27produit_nom\x27).value = opt.value;
                document.getElementById(\x27categorie\x27).value = opt.dataset.categorie;
                return;
            }
        }
        document.getElementById(\x27produit_id\x27).value = \x27\x27;
    });

    document.querySelector(\x27form\x27).addEventListener(\x27submit\x27, (e) => {
        if (!document.getElementById(\x27produit_id\x27).value) {
            e.preventDefault();
            alert(\x27Merci de choisir un produit dans la liste proposée (tapez puis sélectionnez une suggestion).\x27);
            search.focus();
        }
    });
</script>
{% endblock %}", "avis/nouveau.html.twig", "C:\\Users\\21693\\optimisation_ventes\\symfony_project\\templates\\avis\\nouveau.html.twig");
    }
}
