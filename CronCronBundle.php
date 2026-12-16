<?php declare(strict_types=1);

namespace Cron\CronBundle;

use Doctrine\Bundle\DoctrineBundle\DependencyInjection\Compiler\DoctrineOrmMappingsPass;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\HttpKernel\Bundle\Bundle;

class CronCronBundle extends Bundle
{
    public function build(ContainerBuilder $container): void
    {
        parent::build($container);

        // Register entities even when the host app disables Doctrine auto_mapping (e.g. prod).
        if (!class_exists(DoctrineOrmMappingsPass::class)) {
            return;
        }

        $container->addCompilerPass(
            DoctrineOrmMappingsPass::createAttributeMappingDriver(
                ['Cron\\CronBundle\\Entity'],
                [__DIR__.'/Entity']
            )
        );
    }
}
