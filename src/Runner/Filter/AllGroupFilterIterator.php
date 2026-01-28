<?php declare(strict_types=1);
/*
 * This file is part of PHPUnit.
 *
 * (c) Sebastian Bergmann <sebastian@phpunit.de>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */
namespace PHPUnit\Runner\Filter;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\TestSuite;
use PHPUnit\Runner\Phpt\TestCase as PhptTestCase;
use RecursiveFilterIterator;
use RecursiveIterator;
use function in_array;

/**
 * @no-named-arguments Parameter names are not covered by the backward compatibility promise for PHPUnit
 *
 * @internal This class is not covered by the backward compatibility promise for PHPUnit
 */
//final class AllGroupFilterIterator extends GroupFilterIterator
final class AllGroupFilterIterator extends RecursiveFilterIterator
{
    /**
     * @var list<non-empty-string>
     */
//    private readonly array $groupTests;
    private readonly array $allgroupTests;

    public function __construct(RecursiveIterator $iterator, array $groups, TestSuite $suite)
    {
        parent::__construct($iterator);
        $groups = explode(',', $groups[0] ?? []);
        $groupTests = [];
        dump($groups,$suite->groups(),$suite->tests());
        foreach ($suite->groups() as $group => $tests) {
            if (in_array($group, $groups, true)) {
                $groupTests = array_merge($groupTests, $tests);

                array_push($groupTests, ...$groupTests);
            }
        }

        $this->allgroupTests = $groupTests;
    }



    public function accept(): bool
    {
        $test = $this->getInnerIterator()->current();

        if ($test instanceof TestSuite) {
            return true;
        }

        if ( $test instanceof PhptTestCase) {
//            $test = include $test;
//            dump($test);
            return false;
        }
        if ($test instanceof TestCase) {
            return $this->doAccept($test->groups(), $this->allgroupTests);
        }

        return true;
    }

    /**
     * @param non-empty-string       $id
     * @param list<non-empty-string> $groupTests
     */
    protected function doAccept(array $groups, array $groupTests): bool
    {
//        return in_array($id, $groupTests, true);
//        $allGroups= explode(',', $groupTests);
        $allGroups=$groupTests;
        return count(array_intersect($groups, $allGroups)) == count($groups);
//        return $id == ($groupTests[0] ?? '');
    }
}
