<?php

declare(strict_types=1);

namespace Sala\Console\Console\Commands;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'storage:link',
    description: 'Cria o link simbólico public/storage → storage/app/public',
)]
class StorageLink extends Command
{
    protected function configure(): void
    {
        $this->addOption('force', 'f', InputOption::VALUE_NONE, 'Substitui um link/diretório existente');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $root = getcwd();
        $target = $root.'/storage/app/public';
        $link = $root.'/public/storage';

        if (! is_dir($target)) {
            if (! mkdir($target, 0775, true) && ! is_dir($target)) {
                $output->writeln("<error>Não foi possível criar {$target}</error>");

                return Command::FAILURE;
            }
        }

        if (is_link($link) || file_exists($link)) {
            if (! $input->getOption('force')) {
                $output->writeln('<comment>public/storage já existe (use --force para substituir).</comment>');

                return Command::SUCCESS;
            }

            if (! $this->removeExisting($link, $output)) {
                return Command::FAILURE;
            }
        }

        if (! is_dir(dirname($link))) {
            if (! mkdir(dirname($link), 0775, true) && ! is_dir(dirname($link))) {
                $output->writeln('<error>Não foi possível criar public/</error>');

                return Command::FAILURE;
            }
        }

        // Windows: symlink() exige permissão elevada; junction funciona sem admin.
        if (@symlink($target, $link)) {
            $output->writeln('<info>Link criado: public/storage → storage/app/public</info>');

            return Command::SUCCESS;
        }

        $junction = str_replace('/', '\\', $link);
        $targetWindows = str_replace('/', '\\', $target);
        $result = shell_exec(sprintf('mklink /J %s %s 2>&1', escapeshellarg($junction), escapeshellarg($targetWindows)));

        if (is_dir($link)) {
            $output->writeln('<info>Junction criada: public/storage → storage/app/public</info>');

            return Command::SUCCESS;
        }

        $output->writeln('<error>Não foi possível criar o link.</error>');

        if (is_string($result) && trim($result) !== '') {
            $output->writeln('<comment>'.trim($result).'</comment>');
        }

        return Command::FAILURE;
    }

    private function removeExisting(string $link, OutputInterface $output): bool
    {
        if (is_link($link)) {
            if (! unlink($link)) {
                $output->writeln("<error>Não foi possível remover o link {$link}</error>");

                return false;
            }

            return true;
        }

        if (is_dir($link)) {
            if (! rmdir($link)) {
                $output->writeln("<error>Não foi possível remover o diretório {$link}</error>");

                return false;
            }

            return true;
        }

        if (! unlink($link)) {
            $output->writeln("<error>Não foi possível remover o ficheiro {$link}</error>");

            return false;
        }

        return true;
    }
}
