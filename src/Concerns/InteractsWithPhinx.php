<?php

declare(strict_types=1);

namespace Sala\Console\Concerns;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;

trait InteractsWithPhinx
{
    /**
     * Opções partilhadas por todos os comandos Phinx.
     */
    protected function configureCommonPhinxOptions(Command $command): void
    {
        $command
            ->addOption('environment', 'e', InputOption::VALUE_REQUIRED, 'Ambiente alvo')
            ->addOption('configuration', 'c', InputOption::VALUE_REQUIRED, 'Ficheiro de configuração')
            ->addOption('parser', 'p', InputOption::VALUE_REQUIRED, 'Parser de configuração')
            ->addOption('no-info', null, InputOption::VALUE_NONE, 'Oculta informação de debug');
    }

    /**
     * Opções específicas do comando status.
     */
    protected function configureStatusOptions(Command $command): void
    {
        $command->addOption('format', 'f', InputOption::VALUE_REQUIRED, 'Formato de saída (text ou json)');
    }

    /**
     * Opções específicas do comando rollback.
     */
    protected function configureRollbackOptions(Command $command): void
    {
        $command
            ->addOption('target', 't', InputOption::VALUE_REQUIRED, 'Versão alvo do rollback')
            ->addOption('date', 'd', InputOption::VALUE_REQUIRED, 'Data alvo do rollback')
            ->addOption('force', 'f', InputOption::VALUE_NONE, 'Ignora breakpoints')
            ->addOption('dry-run', 'x', InputOption::VALUE_NONE, 'Mostra queries sem executar')
            ->addOption('fake', null, InputOption::VALUE_NONE, 'Marca rollbacks como executados');
    }

    /**
     * Opções específicas do comando breakpoint.
     */
    protected function configureBreakpointOptions(Command $command): void
    {
        $command
            ->addOption('target', 't', InputOption::VALUE_REQUIRED, 'Versão alvo do breakpoint')
            ->addOption('set', 's', InputOption::VALUE_NONE, 'Define o breakpoint')
            ->addOption('unset', 'u', InputOption::VALUE_NONE, 'Remove o breakpoint')
            ->addOption('remove-all', 'r', InputOption::VALUE_NONE, 'Remove todos os breakpoints');
    }

    /**
     * Opções específicas do comando seed:run.
     */
    protected function configureSeedOptions(Command $command): void
    {
        $command
            ->addOption(
                'seed',
                's',
                InputOption::VALUE_REQUIRED | InputOption::VALUE_IS_ARRAY,
                'Nome do seeder (múltiplos permitidos)'
            )
            ->addOption('class', null, InputOption::VALUE_REQUIRED, 'Classe do seeder a executar')
            ->addOption('dry-run', 'x', InputOption::VALUE_NONE, 'Mostra queries sem executar');
    }

    /**
     * Converte as opções fornecidas em flags para o PhinxRunner.
     *
     * @return array<int, string>
     */
    protected function phinxOptions(InputInterface $input): array
    {
        $extra = [];

        foreach (['environment', 'configuration', 'parser', 'format', 'target', 'date', 'seed', 'class'] as $option) {
            if (! $input->hasOption($option)) {
                continue;
            }

            $value = $input->getOption($option);
            $flag = $option === 'class' ? 'seed' : $option;

            foreach ((array) $value as $item) {
                if (is_string($item) && $item !== '') {
                    $extra[] = sprintf('--%s=%s', $flag, escapeshellarg($item));
                }
            }
        }

        foreach (['no-info', 'force', 'dry-run', 'fake', 'set', 'unset', 'remove-all'] as $flag) {
            if ($input->hasOption($flag) && $input->getOption($flag) === true) {
                $extra[] = '--'.$flag;
            }
        }

        return $extra;
    }
}
