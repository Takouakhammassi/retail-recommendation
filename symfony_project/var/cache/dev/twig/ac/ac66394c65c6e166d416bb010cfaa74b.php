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

/* chatbot/index.html.twig */
class __TwigTemplate_647e521358dea8f6d862c54fe692b6cd extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "chatbot/index.html.twig"));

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

        yield "Assistant — Chatbot Ventes";
        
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
        yield "<div class=\"chat-layout\" style=\"min-height: 0; flex: 1;\">
    <!-- Sidebar des conversations -->
    <aside class=\"conv-sidebar\">
        <button class=\"new-conv-btn\" id=\"new-conversation\" type=\"button\">
            <span>➕</span> Nouvelle conversation
        </button>

        <div class=\"conv-list\" id=\"conv-list\">
            ";
        // line 13
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["conversations"]) || array_key_exists("conversations", $context) ? $context["conversations"] : (function () { throw new RuntimeError('Variable "conversations" does not exist.', 13, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["conv"]) {
            // line 14
            yield "                <a href=\"";
            yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_chatbot_conversation", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["conv"], "id", [], "any", false, false, false, 14)]), "html", null, true);
            yield "\"
                   class=\"conv-item ";
            // line 15
            yield (string) (((CoreExtension::getAttribute($this->env, $this->source, $context["conv"], "id", [], "any", false, false, false, 15) == (isset($context["activeConversationId"]) || array_key_exists("activeConversationId", $context) ? $context["activeConversationId"] : (function () { throw new RuntimeError('Variable "activeConversationId" does not exist.', 15, $this->source); })()))) ? ("active") : (""));
            yield "\"
                   data-conv-id=\"";
            // line 16
            yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["conv"], "id", [], "any", false, false, false, 16), "html", null, true);
            yield "\">
                    <span class=\"conv-title\">";
            // line 17
            yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["conv"], "title", [], "any", false, false, false, 17), "html", null, true);
            yield "</span>
                    <button class=\"conv-delete\" type=\"button\" data-delete-conv=\"";
            // line 18
            yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["conv"], "id", [], "any", false, false, false, 18), "html", null, true);
            yield "\" title=\"Supprimer\">✕</button>
                </a>
            ";
            $context['_iterated'] = true;
        }
        // line 20
        if (!$context['_iterated']) {
            // line 21
            yield "                <div class=\"conv-empty-hint\">Aucune conversation pour l\x27instant. Cliquez \"Nouvelle conversation\" ou écrivez directement un message.</div>
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['conv'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 23
        yield "        </div>
    </aside>

    <!-- Panneau de chat -->
    <div class=\"chat-panel\">
        <div class=\"chat-header\">
            <div class=\"who\">
                <div class=\"msg-avatar bot-avatar\" style=\"background:linear-gradient(135deg,var(--indigo),var(--amber));\">🤖</div>
                <div>
                    <div style=\"font-weight:600; font-size:14.5px;\" id=\"chat-title\">
                        ";
        // line 33
        yield (string) (((($tmp = (isset($context["activeConversation"]) || array_key_exists("activeConversation", $context) ? $context["activeConversation"] : (function () { throw new RuntimeError('Variable "activeConversation" does not exist.', 33, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["activeConversation"]) || array_key_exists("activeConversation", $context) ? $context["activeConversation"] : (function () { throw new RuntimeError('Variable "activeConversation" does not exist.', 33, $this->source); })()), "title", [], "any", false, false, false, 33), "html", null, true)) : ("Nouvelle conversation"));
        yield "
                    </div>
                    <div class=\"status\">En ligne</div>
                </div>
            </div>
            <button id=\"delete-conversation\" class=\"btn-ghost-danger\" style=\"";
        // line 38
        yield (string) (((($tmp = (isset($context["activeConversation"]) || array_key_exists("activeConversation", $context) ? $context["activeConversation"] : (function () { throw new RuntimeError('Variable "activeConversation" does not exist.', 38, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("") : ("display:none;"));
        yield "\">Effacer cette conversation</button>
        </div>

        <div class=\"chat-thread\" id=\"chat-thread\">
            <div class=\"chat-empty\" id=\"chat-empty\">
                <div class=\"glyph\">💬</div>
                <p>Posez-moi une question sur nos produits, nos prix, nos magasins ou nos promotions.</p>
                <div class=\"suggestion-chips\">
                    <button class=\"suggestion-chip\" type=\"button\">Quel est le produit le moins cher ?</button>
                    <button class=\"suggestion-chip\" type=\"button\">Où sont vos magasins ?</button>
                    <button class=\"suggestion-chip\" type=\"button\">Y a-t-il des promotions ?</button>
                </div>
            </div>
        </div>

        <div class=\"chat-composer\">
            <div class=\"composer-box\">
                <textarea id=\"user-input\" rows=\"1\" placeholder=\"Écrivez votre message…\"></textarea>
                <button id=\"send-message\" class=\"send-btn\" type=\"button\" aria-label=\"Envoyer\">➤</button>
            </div>
            <div class=\"composer-hint\">Entrée pour envoyer · Maj+Entrée pour un saut de ligne</div>
        </div>
    </div>
</div>

<div class=\"modal-overlay\" id=\"confirm-delete-modal\">
    <div class=\"modal-box\">
        <h3>Effacer cette conversation ?</h3>
        <p>Tous les messages de cette conversation seront définitivement supprimés. Cette action est irréversible.</p>
        <div class=\"modal-actions\">
            <button class=\"btn-secondary\" id=\"cancel-delete\">Annuler</button>
            <button class=\"btn-danger\" id=\"confirm-delete\">Effacer</button>
        </div>
    </div>
</div>

<div id=\"toast\"></div>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    // line 77
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_javascripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        // line 78
        yield "<script>
    window.CHATBOT_CONFIG = {
        activeConversationId: ";
        // line 80
        yield (string) (((($tmp = (isset($context["activeConversationId"]) || array_key_exists("activeConversationId", $context) ? $context["activeConversationId"] : (function () { throw new RuntimeError('Variable "activeConversationId" does not exist.', 80, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["activeConversationId"], "html", null, true)) : ("null"));
        yield ",
    };
</script>
<script src=\"";
        // line 83
        yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("js/chatbot.js"), "html", null, true);
        yield "\"></script>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "chatbot/index.html.twig";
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
        return array (  222 => 83,  216 => 80,  212 => 78,  202 => 77,  156 => 38,  148 => 33,  136 => 23,  128 => 21,  126 => 20,  119 => 18,  115 => 17,  111 => 16,  107 => 15,  102 => 14,  97 => 13,  87 => 5,  77 => 4,  60 => 2,  43 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27shared/_app_base.html.twig\x27 %}
{% block title %}Assistant — Chatbot Ventes{% endblock %}

{% block app_content %}
<div class=\"chat-layout\" style=\"min-height: 0; flex: 1;\">
    <!-- Sidebar des conversations -->
    <aside class=\"conv-sidebar\">
        <button class=\"new-conv-btn\" id=\"new-conversation\" type=\"button\">
            <span>➕</span> Nouvelle conversation
        </button>

        <div class=\"conv-list\" id=\"conv-list\">
            {% for conv in conversations %}
                <a href=\"{{ path(\x27app_chatbot_conversation\x27, {id: conv.id}) }}\"
                   class=\"conv-item {{ conv.id == activeConversationId ? \x27active\x27 : \x27\x27 }}\"
                   data-conv-id=\"{{ conv.id }}\">
                    <span class=\"conv-title\">{{ conv.title }}</span>
                    <button class=\"conv-delete\" type=\"button\" data-delete-conv=\"{{ conv.id }}\" title=\"Supprimer\">✕</button>
                </a>
            {% else %}
                <div class=\"conv-empty-hint\">Aucune conversation pour l\x27instant. Cliquez \"Nouvelle conversation\" ou écrivez directement un message.</div>
            {% endfor %}
        </div>
    </aside>

    <!-- Panneau de chat -->
    <div class=\"chat-panel\">
        <div class=\"chat-header\">
            <div class=\"who\">
                <div class=\"msg-avatar bot-avatar\" style=\"background:linear-gradient(135deg,var(--indigo),var(--amber));\">🤖</div>
                <div>
                    <div style=\"font-weight:600; font-size:14.5px;\" id=\"chat-title\">
                        {{ activeConversation ? activeConversation.title : \x27Nouvelle conversation\x27 }}
                    </div>
                    <div class=\"status\">En ligne</div>
                </div>
            </div>
            <button id=\"delete-conversation\" class=\"btn-ghost-danger\" style=\"{{ activeConversation ? \x27\x27 : \x27display:none;\x27 }}\">Effacer cette conversation</button>
        </div>

        <div class=\"chat-thread\" id=\"chat-thread\">
            <div class=\"chat-empty\" id=\"chat-empty\">
                <div class=\"glyph\">💬</div>
                <p>Posez-moi une question sur nos produits, nos prix, nos magasins ou nos promotions.</p>
                <div class=\"suggestion-chips\">
                    <button class=\"suggestion-chip\" type=\"button\">Quel est le produit le moins cher ?</button>
                    <button class=\"suggestion-chip\" type=\"button\">Où sont vos magasins ?</button>
                    <button class=\"suggestion-chip\" type=\"button\">Y a-t-il des promotions ?</button>
                </div>
            </div>
        </div>

        <div class=\"chat-composer\">
            <div class=\"composer-box\">
                <textarea id=\"user-input\" rows=\"1\" placeholder=\"Écrivez votre message…\"></textarea>
                <button id=\"send-message\" class=\"send-btn\" type=\"button\" aria-label=\"Envoyer\">➤</button>
            </div>
            <div class=\"composer-hint\">Entrée pour envoyer · Maj+Entrée pour un saut de ligne</div>
        </div>
    </div>
</div>

<div class=\"modal-overlay\" id=\"confirm-delete-modal\">
    <div class=\"modal-box\">
        <h3>Effacer cette conversation ?</h3>
        <p>Tous les messages de cette conversation seront définitivement supprimés. Cette action est irréversible.</p>
        <div class=\"modal-actions\">
            <button class=\"btn-secondary\" id=\"cancel-delete\">Annuler</button>
            <button class=\"btn-danger\" id=\"confirm-delete\">Effacer</button>
        </div>
    </div>
</div>

<div id=\"toast\"></div>
{% endblock %}

{% block javascripts %}
<script>
    window.CHATBOT_CONFIG = {
        activeConversationId: {{ activeConversationId ?: \x27null\x27 }},
    };
</script>
<script src=\"{{ asset(\x27js/chatbot.js\x27) }}\"></script>
{% endblock %}
", "chatbot/index.html.twig", "C:\\Users\\21693\\optimisation_ventes\\symfony_project\\templates\\chatbot\\index.html.twig");
    }
}
