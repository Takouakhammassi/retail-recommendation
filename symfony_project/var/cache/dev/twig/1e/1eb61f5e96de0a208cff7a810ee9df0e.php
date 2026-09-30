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

/* registration/confirmation_email.html.twig */
class __TwigTemplate_eb577711bcd1ebf593e2f4e4bb21312e extends Template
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
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "registration/confirmation_email.html.twig"));

        // line 1
        yield "<div style=\"font-family: Arial, sans-serif; max-width: 480px; margin: 0 auto; padding: 32px; color:#12172B;\">
    <h2 style=\"color:#5B5FEF;\">Bienvenue sur Chatbot Ventes 👋</h2>
    <p>Merci de votre inscription ! Confirmez votre adresse email pour activer votre compte :</p>
    <p style=\"text-align:center; margin: 28px 0;\">
        <a href=\"";
        // line 5
        yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["signedUrl"]) || array_key_exists("signedUrl", $context) ? $context["signedUrl"] : (function () { throw new RuntimeError('Variable "signedUrl" does not exist.', 5, $this->source); })()), "html", null, true);
        yield "\" style=\"background:#5B5FEF; color:#fff; padding:12px 24px; border-radius:8px; text-decoration:none; font-weight:600;\">
            Confirmer mon email
        </a>
    </p>
    <p style=\"font-size:13px; color:#8891B5;\">
        Ce lien expire ";
        // line 10
        yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans((isset($context["expiresAtMessageKey"]) || array_key_exists("expiresAtMessageKey", $context) ? $context["expiresAtMessageKey"] : (function () { throw new RuntimeError('Variable "expiresAtMessageKey" does not exist.', 10, $this->source); })()), (isset($context["expiresAtMessageData"]) || array_key_exists("expiresAtMessageData", $context) ? $context["expiresAtMessageData"] : (function () { throw new RuntimeError('Variable "expiresAtMessageData" does not exist.', 10, $this->source); })()), "ResetPasswordBundle"), "html", null, true);
        yield ".
        Si vous n\x27êtes pas à l\x27origine de cette inscription, ignorez cet email.
    </p>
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
        return "registration/confirmation_email.html.twig";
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
        return array (  60 => 10,  52 => 5,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<div style=\"font-family: Arial, sans-serif; max-width: 480px; margin: 0 auto; padding: 32px; color:#12172B;\">
    <h2 style=\"color:#5B5FEF;\">Bienvenue sur Chatbot Ventes 👋</h2>
    <p>Merci de votre inscription ! Confirmez votre adresse email pour activer votre compte :</p>
    <p style=\"text-align:center; margin: 28px 0;\">
        <a href=\"{{ signedUrl }}\" style=\"background:#5B5FEF; color:#fff; padding:12px 24px; border-radius:8px; text-decoration:none; font-weight:600;\">
            Confirmer mon email
        </a>
    </p>
    <p style=\"font-size:13px; color:#8891B5;\">
        Ce lien expire {{ expiresAtMessageKey|trans(expiresAtMessageData, \x27ResetPasswordBundle\x27) }}.
        Si vous n\x27êtes pas à l\x27origine de cette inscription, ignorez cet email.
    </p>
</div>
", "registration/confirmation_email.html.twig", "C:\\Users\\21693\\optimisation_ventes\\symfony_project\\templates\\registration\\confirmation_email.html.twig");
    }
}
