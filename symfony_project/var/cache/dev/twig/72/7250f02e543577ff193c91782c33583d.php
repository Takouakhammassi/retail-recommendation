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

/* sentiment/index.html.twig */
class __TwigTemplate_d72124cf5d31e96c1515b3ab7070aa1f extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "sentiment/index.html.twig"));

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

        yield "Avis Clients — Chatbot Ventes";
        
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
    <h1>💬 Avis Clients — Analyse de sentiment</h1>
</div>

";
        // line 9
        if ( !(($tmp = (isset($context["available"]) || array_key_exists("available", $context) ? $context["available"] : (function () { throw new RuntimeError('Variable "available" does not exist.', 9, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 10
            yield "<div class=\"sentiment-page\">
    <div class=\"sentiment-empty\">
        <div class=\"glyph\">🤖💤</div>
        <p><b>L\x27analyse de sentiment n\x27est pas disponible pour le moment.</b></p>
        <p style=\"font-size:13px; max-width:420px; margin:8px auto 0;\">";
            // line 14
            yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["reason"]) || array_key_exists("reason", $context) ? $context["reason"] : (function () { throw new RuntimeError('Variable "reason" does not exist.', 14, $this->source); })()), "html", null, true);
            yield "</p>
        <p style=\"font-size:12.5px; margin-top:14px;\">
            Vérifiez que Flask tourne bien et que le modèle <code>sentiment_camembert_finetune</code>
            a été placé dans <code>flask_app/models/</code> (généré par le notebook
            <code>SentimentAnalysis_FineTuning.ipynb</code>).
        </p>
        <a href=\"";
            // line 20
            yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_avis_nouveau");
            yield "\" class=\"btn-primary\" style=\"width:auto; padding:10px 20px; text-decoration:none; display:inline-block; margin-top:18px;\">
            ✍️ Laisser le premier avis
        </a>
    </div>
</div>
";
        } else {
            // line 26
            yield "<div class=\"sentiment-page\">

    <div class=\"avis-actions\">
        <a href=\"";
            // line 29
            yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_avis_nouveau");
            yield "\" class=\"btn-primary\" style=\"width:auto; padding:10px 20px; text-decoration:none; display:inline-block;\">
            ✍️ Laisser un avis
        </a>
    </div>

    ";
            // line 34
            if ((array_key_exists("totalLive", $context) && ((isset($context["totalLive"]) || array_key_exists("totalLive", $context) ? $context["totalLive"] : (function () { throw new RuntimeError('Variable "totalLive" does not exist.', 34, $this->source); })()) > 0))) {
                // line 35
                yield "        <p style=\"font-size:12.5px; color:var(--success); margin:-10px 0 18px;\">
            ✓ Dont ";
                // line 36
                yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["totalLive"]) || array_key_exists("totalLive", $context) ? $context["totalLive"] : (function () { throw new RuntimeError('Variable "totalLive" does not exist.', 36, $this->source); })()), "html", null, true);
                yield " avis déposé";
                yield (string) ((((isset($context["totalLive"]) || array_key_exists("totalLive", $context) ? $context["totalLive"] : (function () { throw new RuntimeError('Variable "totalLive" does not exist.', 36, $this->source); })()) > 1)) ? ("s") : (""));
                yield " en direct par les utilisateurs de l\x27application.
        </p>
    ";
            }
            // line 39
            yield "
    <div class=\"card-grid\" style=\"padding:0; margin-bottom: 8px;\">
        <div class=\"info-card\">
            <div class=\"k\">";
            // line 42
            yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["global"]) || array_key_exists("global", $context) ? $context["global"] : (function () { throw new RuntimeError('Variable "global" does not exist.', 42, $this->source); })()), "total", [], "any", false, false, false, 42), "html", null, true);
            yield "</div>
            <div class=\"l\">Avis analysés</div>
        </div>
        <div class=\"info-card\">
            <div class=\"k\">";
            // line 46
            yield (string) (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["global"]) || array_key_exists("global", $context) ? $context["global"] : (function () { throw new RuntimeError('Variable "global" does not exist.', 46, $this->source); })()), "total", [], "any", false, false, false, 46) > 0)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::round(((CoreExtension::getAttribute($this->env, $this->source, (isset($context["global"]) || array_key_exists("global", $context) ? $context["global"] : (function () { throw new RuntimeError('Variable "global" does not exist.', 46, $this->source); })()), "positif", [], "any", false, false, false, 46) / CoreExtension::getAttribute($this->env, $this->source, (isset($context["global"]) || array_key_exists("global", $context) ? $context["global"] : (function () { throw new RuntimeError('Variable "global" does not exist.', 46, $this->source); })()), "total", [], "any", false, false, false, 46)) * 100)), "html", null, true)) : (0));
            yield "%</div>
            <div class=\"l\">Avis positifs</div>
        </div>
        <div class=\"info-card\">
            <div class=\"k\">";
            // line 50
            yield (string) (((CoreExtension::getAttribute($this->env, $this->source, ($context["global"] ?? null), "note_moyenne", [], "any", true, true, false, 50) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["global"]) || array_key_exists("global", $context) ? $context["global"] : (function () { throw new RuntimeError('Variable "global" does not exist.', 50, $this->source); })()), "note_moyenne", [], "any", false, false, false, 50)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["global"]) || array_key_exists("global", $context) ? $context["global"] : (function () { throw new RuntimeError('Variable "global" does not exist.', 50, $this->source); })()), "note_moyenne", [], "any", false, false, false, 50), "html", null, true)) : ("—"));
            yield "/5</div>
            <div class=\"l\">Note moyenne</div>
        </div>
    </div>

    <div class=\"sentiment-legend\" style=\"margin-top:22px;\">
        <span><i class=\"dot dot-positif\"></i> Positif</span>
        <span><i class=\"dot dot-neutre\"></i> Neutre</span>
        <span><i class=\"dot dot-negatif\"></i> Négatif</span>
    </div>

    <div class=\"section-title\">Sentiment par catégorie de produit</div>

    ";
            // line 63
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["parCategorie"]) || array_key_exists("parCategorie", $context) ? $context["parCategorie"] : (function () { throw new RuntimeError('Variable "parCategorie" does not exist.', 63, $this->source); })()));
            foreach ($context['_seq'] as $context["cat"] => $context["stats"]) {
                // line 64
                yield "        ";
                $context["pctPositif"] = (((CoreExtension::getAttribute($this->env, $this->source, $context["stats"], "total", [], "any", false, false, false, 64) > 0)) ? (((CoreExtension::getAttribute($this->env, $this->source, $context["stats"], "positif", [], "any", false, false, false, 64) / CoreExtension::getAttribute($this->env, $this->source, $context["stats"], "total", [], "any", false, false, false, 64)) * 100)) : (0));
                // line 65
                yield "        ";
                $context["pctNeutre"] = (((CoreExtension::getAttribute($this->env, $this->source, $context["stats"], "total", [], "any", false, false, false, 65) > 0)) ? (((CoreExtension::getAttribute($this->env, $this->source, $context["stats"], "neutre", [], "any", false, false, false, 65) / CoreExtension::getAttribute($this->env, $this->source, $context["stats"], "total", [], "any", false, false, false, 65)) * 100)) : (0));
                // line 66
                yield "        ";
                $context["pctNegatif"] = (((CoreExtension::getAttribute($this->env, $this->source, $context["stats"], "total", [], "any", false, false, false, 66) > 0)) ? (((CoreExtension::getAttribute($this->env, $this->source, $context["stats"], "négatif", [], "any", false, false, false, 66) / CoreExtension::getAttribute($this->env, $this->source, $context["stats"], "total", [], "any", false, false, false, 66)) * 100)) : (0));
                // line 67
                yield "        <div class=\"category-row\">
            <div class=\"cat-head\">
                <span class=\"name\">";
                // line 69
                yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["cat"], "html", null, true);
                yield "</span>
                <span class=\"meta\">";
                // line 70
                yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["stats"], "total", [], "any", false, false, false, 70), "html", null, true);
                yield " avis · note moyenne ";
                yield (string) (((CoreExtension::getAttribute($this->env, $this->source, $context["stats"], "note_moyenne", [], "any", true, true, false, 70) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, $context["stats"], "note_moyenne", [], "any", false, false, false, 70)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["stats"], "note_moyenne", [], "any", false, false, false, 70), "html", null, true)) : ("—"));
                yield "/5</span>
            </div>
            <div class=\"sentiment-bar\">
                <div class=\"seg-positif\" style=\"width: ";
                // line 73
                yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["pctPositif"]) || array_key_exists("pctPositif", $context) ? $context["pctPositif"] : (function () { throw new RuntimeError('Variable "pctPositif" does not exist.', 73, $this->source); })()), "html", null, true);
                yield "%;\"></div>
                <div class=\"seg-neutre\" style=\"width: ";
                // line 74
                yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["pctNeutre"]) || array_key_exists("pctNeutre", $context) ? $context["pctNeutre"] : (function () { throw new RuntimeError('Variable "pctNeutre" does not exist.', 74, $this->source); })()), "html", null, true);
                yield "%;\"></div>
                <div class=\"seg-negatif\" style=\"width: ";
                // line 75
                yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["pctNegatif"]) || array_key_exists("pctNegatif", $context) ? $context["pctNegatif"] : (function () { throw new RuntimeError('Variable "pctNegatif" does not exist.', 75, $this->source); })()), "html", null, true);
                yield "%;\"></div>
            </div>
            <div class=\"meta\" style=\"font-size:11.5px;\">
                ";
                // line 78
                yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["stats"], "positif", [], "any", false, false, false, 78), "html", null, true);
                yield " positifs · ";
                yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["stats"], "neutre", [], "any", false, false, false, 78), "html", null, true);
                yield " neutres · ";
                yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["stats"], "négatif", [], "any", false, false, false, 78), "html", null, true);
                yield " négatifs
            </div>
        </div>
    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['cat'], $context['stats'], $context['_parent']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
            // line 82
            yield "
    <div class=\"section-title\">⚠️ Avis négatifs à traiter en priorité</div>

    ";
            // line 85
            if (Twig\Extension\CoreExtension::testEmpty((isset($context["avisNegatifs"]) || array_key_exists("avisNegatifs", $context) ? $context["avisNegatifs"] : (function () { throw new RuntimeError('Variable "avisNegatifs" does not exist.', 85, $this->source); })()))) {
                // line 86
                yield "        <p style=\"color:var(--text-muted); font-size:13.5px;\">Aucun avis négatif détecté avec une forte confiance — bon signe !</p>
    ";
            } else {
                // line 88
                yield "        ";
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable((isset($context["avisNegatifs"]) || array_key_exists("avisNegatifs", $context) ? $context["avisNegatifs"] : (function () { throw new RuntimeError('Variable "avisNegatifs" does not exist.', 88, $this->source); })()));
                foreach ($context['_seq'] as $context["_key"] => $context["avis"]) {
                    // line 89
                    yield "            <div class=\"review-card\">
                <div class=\"review-head\">
                    <span><b>";
                    // line 91
                    yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["avis"], "Nom_Produit", [], "any", false, false, false, 91), "html", null, true);
                    yield "</b></span>
                    <span class=\"badge-note\">";
                    // line 92
                    yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["avis"], "Note", [], "any", false, false, false, 92), "html", null, true);
                    yield "/5 · confiance ";
                    yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::round((CoreExtension::getAttribute($this->env, $this->source, $context["avis"], "confiance", [], "any", false, false, false, 92) * 100)), "html", null, true);
                    yield "%</span>
                </div>
                <p>";
                    // line 94
                    yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["avis"], "Commentaire", [], "any", false, false, false, 94), "html", null, true);
                    yield "</p>
            </div>
        ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['avis'], $context['_parent']);
                $context = array_intersect_key($context, $_parent);
                $context += $_parent;
                // line 97
                yield "    ";
            }
            // line 98
            yield "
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
        return "sentiment/index.html.twig";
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
        return array (  281 => 98,  278 => 97,  268 => 94,  261 => 92,  257 => 91,  253 => 89,  248 => 88,  244 => 86,  242 => 85,  237 => 82,  222 => 78,  216 => 75,  212 => 74,  208 => 73,  200 => 70,  196 => 69,  192 => 67,  189 => 66,  186 => 65,  183 => 64,  179 => 63,  163 => 50,  156 => 46,  149 => 42,  144 => 39,  136 => 36,  133 => 35,  131 => 34,  123 => 29,  118 => 26,  109 => 20,  100 => 14,  94 => 10,  92 => 9,  86 => 5,  76 => 4,  59 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27shared/_app_base.html.twig\x27 %}
{% block title %}Avis Clients — Chatbot Ventes{% endblock %}

{% block app_content %}
<div class=\"app-topbar\">
    <h1>💬 Avis Clients — Analyse de sentiment</h1>
</div>

{% if not available %}
<div class=\"sentiment-page\">
    <div class=\"sentiment-empty\">
        <div class=\"glyph\">🤖💤</div>
        <p><b>L\x27analyse de sentiment n\x27est pas disponible pour le moment.</b></p>
        <p style=\"font-size:13px; max-width:420px; margin:8px auto 0;\">{{ reason }}</p>
        <p style=\"font-size:12.5px; margin-top:14px;\">
            Vérifiez que Flask tourne bien et que le modèle <code>sentiment_camembert_finetune</code>
            a été placé dans <code>flask_app/models/</code> (généré par le notebook
            <code>SentimentAnalysis_FineTuning.ipynb</code>).
        </p>
        <a href=\"{{ path(\x27app_avis_nouveau\x27) }}\" class=\"btn-primary\" style=\"width:auto; padding:10px 20px; text-decoration:none; display:inline-block; margin-top:18px;\">
            ✍️ Laisser le premier avis
        </a>
    </div>
</div>
{% else %}
<div class=\"sentiment-page\">

    <div class=\"avis-actions\">
        <a href=\"{{ path(\x27app_avis_nouveau\x27) }}\" class=\"btn-primary\" style=\"width:auto; padding:10px 20px; text-decoration:none; display:inline-block;\">
            ✍️ Laisser un avis
        </a>
    </div>

    {% if totalLive is defined and totalLive > 0 %}
        <p style=\"font-size:12.5px; color:var(--success); margin:-10px 0 18px;\">
            ✓ Dont {{ totalLive }} avis déposé{{ totalLive > 1 ? \x27s\x27 : \x27\x27 }} en direct par les utilisateurs de l\x27application.
        </p>
    {% endif %}

    <div class=\"card-grid\" style=\"padding:0; margin-bottom: 8px;\">
        <div class=\"info-card\">
            <div class=\"k\">{{ global.total }}</div>
            <div class=\"l\">Avis analysés</div>
        </div>
        <div class=\"info-card\">
            <div class=\"k\">{{ global.total > 0 ? (global.positif / global.total * 100)|round : 0 }}%</div>
            <div class=\"l\">Avis positifs</div>
        </div>
        <div class=\"info-card\">
            <div class=\"k\">{{ global.note_moyenne ?? \x27—\x27 }}/5</div>
            <div class=\"l\">Note moyenne</div>
        </div>
    </div>

    <div class=\"sentiment-legend\" style=\"margin-top:22px;\">
        <span><i class=\"dot dot-positif\"></i> Positif</span>
        <span><i class=\"dot dot-neutre\"></i> Neutre</span>
        <span><i class=\"dot dot-negatif\"></i> Négatif</span>
    </div>

    <div class=\"section-title\">Sentiment par catégorie de produit</div>

    {% for cat, stats in parCategorie %}
        {% set pctPositif = stats.total > 0 ? (stats.positif / stats.total * 100) : 0 %}
        {% set pctNeutre = stats.total > 0 ? (stats.neutre / stats.total * 100) : 0 %}
        {% set pctNegatif = stats.total > 0 ? (stats.négatif / stats.total * 100) : 0 %}
        <div class=\"category-row\">
            <div class=\"cat-head\">
                <span class=\"name\">{{ cat }}</span>
                <span class=\"meta\">{{ stats.total }} avis · note moyenne {{ stats.note_moyenne ?? \x27—\x27 }}/5</span>
            </div>
            <div class=\"sentiment-bar\">
                <div class=\"seg-positif\" style=\"width: {{ pctPositif }}%;\"></div>
                <div class=\"seg-neutre\" style=\"width: {{ pctNeutre }}%;\"></div>
                <div class=\"seg-negatif\" style=\"width: {{ pctNegatif }}%;\"></div>
            </div>
            <div class=\"meta\" style=\"font-size:11.5px;\">
                {{ stats.positif }} positifs · {{ stats.neutre }} neutres · {{ stats.négatif }} négatifs
            </div>
        </div>
    {% endfor %}

    <div class=\"section-title\">⚠️ Avis négatifs à traiter en priorité</div>

    {% if avisNegatifs is empty %}
        <p style=\"color:var(--text-muted); font-size:13.5px;\">Aucun avis négatif détecté avec une forte confiance — bon signe !</p>
    {% else %}
        {% for avis in avisNegatifs %}
            <div class=\"review-card\">
                <div class=\"review-head\">
                    <span><b>{{ avis.Nom_Produit }}</b></span>
                    <span class=\"badge-note\">{{ avis.Note }}/5 · confiance {{ (avis.confiance * 100)|round }}%</span>
                </div>
                <p>{{ avis.Commentaire }}</p>
            </div>
        {% endfor %}
    {% endif %}

</div>
{% endif %}
{% endblock %}", "sentiment/index.html.twig", "C:\\Users\\21693\\optimisation_ventes\\symfony_project\\templates\\sentiment\\index.html.twig");
    }
}
