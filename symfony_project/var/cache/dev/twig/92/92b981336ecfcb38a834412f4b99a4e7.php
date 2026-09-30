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

/* reset_password/email.html.twig */
class __TwigTemplate_c5e8b850bdbcb4ff4035ef48c01595d8 extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "reset_password/email.html.twig"));

        // line 1
        yield "<div style=\"font-family: Arial, sans-serif; max-width: 480px; margin: 0 auto; padding: 32px; color:#12172B;\">
    <h2 style=\"color:#5B5FEF;\">Réinitialisation de mot de passe</h2>
    <p>Vous avez demandé à réinitialiser votre mot de passe. Cliquez sur le bouton ci-dessous :</p>
    <p style=\"text-align:center; margin: 28px 0;\">
        <a href=\"";
        // line 5
        yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\HttpFoundationExtension']->generateAbsoluteUrl($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_reset_password", ["token" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["resetToken"]) || array_key_exists("resetToken", $context) ? $context["resetToken"] : (function () { throw new RuntimeError('Variable "resetToken" does not exist.', 5, $this->source); })()), "token", [], "any", false, false, false, 5)])), "html", null, true);
        yield "\"
           style=\"background:#5B5FEF; color:#fff; padding:12px 24px; border-radius:8px; text-decoration:none; font-weight:600;\">
            Réinitialiser mon mot de passe
        </a>
    </p>
    <p style=\"font-size:13px; color:#8891B5;\">
        Ce lien expire dans ";
        // line 11
        yield (string) $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, (isset($context["resetToken"]) || array_key_exists("resetToken", $context) ? $context["resetToken"] : (function () { throw new RuntimeError('Variable "resetToken" does not exist.', 11, $this->source); })()), "expirationMessageKey", [], "any", false, false, false, 11), CoreExtension::getAttribute($this->env, $this->source, (isset($context["resetToken"]) || array_key_exists("resetToken", $context) ? $context["resetToken"] : (function () { throw new RuntimeError('Variable "resetToken" does not exist.', 11, $this->source); })()), "expirationMessageData", [], "any", false, false, false, 11), "ResetPasswordBundle"), "html", null, true);
        yield ".
        Si vous n\x27êtes pas à l\x27origine de cette demande, ignorez cet email.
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
        return "reset_password/email.html.twig";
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
        return array (  61 => 11,  52 => 5,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<div style=\"font-family: Arial, sans-serif; max-width: 480px; margin: 0 auto; padding: 32px; color:#12172B;\">
    <h2 style=\"color:#5B5FEF;\">Réinitialisation de mot de passe</h2>
    <p>Vous avez demandé à réinitialiser votre mot de passe. Cliquez sur le bouton ci-dessous :</p>
    <p style=\"text-align:center; margin: 28px 0;\">
        <a href=\"{{ absolute_url(path(\x27app_reset_password\x27, {token: resetToken.token})) }}\"
           style=\"background:#5B5FEF; color:#fff; padding:12px 24px; border-radius:8px; text-decoration:none; font-weight:600;\">
            Réinitialiser mon mot de passe
        </a>
    </p>
    <p style=\"font-size:13px; color:#8891B5;\">
        Ce lien expire dans {{ resetToken.expirationMessageKey|trans(resetToken.expirationMessageData, \x27ResetPasswordBundle\x27) }}.
        Si vous n\x27êtes pas à l\x27origine de cette demande, ignorez cet email.
    </p>
</div>
", "reset_password/email.html.twig", "C:\\Users\\21693\\optimisation_ventes\\symfony_project\\templates\\reset_password\\email.html.twig");
    }
}
