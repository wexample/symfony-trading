<?php

namespace Wexample\SymfonyTrading\Tests\Integration;

use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Console\Tester\CommandTester;
use Symfony\Component\Filesystem\Filesystem;
use Wexample\Pseudocode\Parser\ParserContext;
use Wexample\Pseudocode\Resolver\ReflectionInheritanceResolver;
use Wexample\SymfonyApi\Command\ExportEntitiesCommand;
use Wexample\SymfonyPseudocode\Generator\SymfonyPseudocodeGenerator;
use Wexample\SymfonyTrading\Entity\EngineAccount;
use Wexample\SymfonyTrading\Entity\Fill;
use Wexample\SymfonyTrading\Entity\Order;
use Wexample\SymfonyTrading\Entity\OrderIntent;
use Wexample\SymfonyTrading\Entity\PaperLedger;

/**
 * What the package ships of the engines' entities says what their mapping
 * says: exported again from the code, the pseudocode and the json — its table
 * and columns with it, what the Python entities are generated from
 * (wexample-trading) — come out as they are shipped. A column changed without
 * exporting again fails here, not in the Python engine writing the table.
 *
 * To export again, run this test with WEX_EXPORT_ENTITIES=1, which writes them
 * in place.
 */
class EntityExportTest extends KernelTestCase
{
    private string $dir;

    protected function setUp(): void
    {
        self::bootKernel();
        $this->dir = sys_get_temp_dir().'/trading-export-'.uniqid();
    }

    protected function tearDown(): void
    {
        (new Filesystem())->remove($this->dir);
        parent::tearDown();
    }

    /**
     * @return iterable<string, array{class-string, string, string}>
     */
    public static function journalEntities(): iterable
    {
        yield 'order_intent' => [OrderIntent::class, 'order_intent', 'trading_order_intent'];
        yield 'order' => [Order::class, 'order', 'trading_order'];
        yield 'fill' => [Fill::class, 'fill', 'trading_fill'];
        yield 'engine_account' => [EngineAccount::class, 'engine_account', 'trading_engine_account'];
        yield 'paper_ledger' => [PaperLedger::class, 'paper_ledger', 'trading_paper_ledger'];
    }

    /**
     * @param class-string $class
     */
    #[DataProvider('journalEntities')]
    public function testTheShippedExportSaysWhatTheMappingSays(string $class, string $name, string $table): void
    {
        $package = dirname(__DIR__, 2);
        $entityFile = (new \ReflectionClass($class))->getFileName();

        // As the pseudocode command does: the members of its parent class read by reflection.
        $generator = new SymfonyPseudocodeGenerator();
        $generator->setParserContext(new ParserContext(new ReflectionInheritanceResolver()));
        $generator->generateFromFileAndSave($entityFile, $package.'/src/', $this->dir.'/pseudocode/');

        $tester = new CommandTester(new ExportEntitiesCommand(self::$kernel, self::getContainer()->get('doctrine')));
        $tester->execute([
            '--source' => $this->dir.'/pseudocode/entity',
            '--output' => $this->dir.'/json',
            '--'.ExportEntitiesCommand::OPTION_WITH_ORM => true,
        ]);
        $tester->assertCommandIsSuccessful($tester->getDisplay());

        $exported = [
            'pseudocode/entity/'.$name.'.yml' => $this->dir.'/pseudocode/entity/'.$name.'.yml',
            'assets/data/entity/'.$name.'.json' => $this->dir.'/json/'.$name.'.json',
        ];

        if (getenv('WEX_EXPORT_ENTITIES')) {
            foreach ($exported as $shipped => $file) {
                (new Filesystem())->copy($file, $package.'/'.$shipped, true);
            }
        }

        foreach ($exported as $shipped => $file) {
            $this->assertFileEquals($file, $package.'/'.$shipped, $shipped.' is not what the code exports: export it again.');
        }

        $json = json_decode(file_get_contents($exported['assets/data/entity/'.$name.'.json']), true);
        $this->assertSame($table, $json['orm']['table']);
    }
}
