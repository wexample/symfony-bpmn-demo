<?php

namespace Wexample\SymfonyBpmnDemo\DependencyInjection;

use ReflectionClass;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Wexample\PhpBpmn\Class\Xml\BpmnXmlReader;
use Wexample\SymfonyHelpers\DependencyInjection\AbstractWexampleSymfonyExtension;

class WexampleSymfonyBpmnDemoExtension extends AbstractWexampleSymfonyExtension
{
    /**
     * The examples of php-bpmn added to the registry, so that installing the
     * bundle is all an application does: a rental agency, an advisory firm,
     * and the article review played on the teams of symfony-user-demo — its
     * lanes already say the grant each takes.
     */
    public function prepend(ContainerBuilder $container): void
    {
        parent::prepend($container);

        $examples = dirname((string) (new ReflectionClass(BpmnXmlReader::class))->getFileName(), 4) . '/examples';

        // Naming the examples takes the place of the default directory of
        // symfony-bpmn: it is named with them, where the application names
        // none of its own, so that its processes stay beside the examples.
        $named = array_column($container->getExtensionConfig('wexample_symfony_bpmn'), 'paths');

        $container->prependExtensionConfig('wexample_symfony_bpmn', ['paths' => $named ? [$examples] : ['%kernel.project_dir%/config/bpmn', $examples]]);
    }
}
