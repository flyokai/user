<?php

namespace Flyokai\User\Setup\Install\Db;

use Laminas\Db\Sql\ExpressionInterface;
use Flyokai\Application\Application\AbortException;
use Flyokai\Application\Setup\AbstractStep;
use Flyokai\Application\Setup\Context;
use Laminas\Db\Sql\Ddl;
use Laminas\Db\Sql\Ddl\Column;
use Laminas\Db\Sql\Ddl\Constraint;
use Laminas\Db\Sql\Ddl\Index\Index;
use Flyokai\Application\Setup\TableName as CoreTableName;
use Flyokai\User\Setup\TableName;
use Flyokai\Application\DB\Sql\Ddl\Column as MyColumn;

class UserTables extends AbstractStep
{
    /**
     * @throws AbortException
     */
    protected function _execute(Context $context): void
    {
        $userTbl = (new Ddl\CreateTable(TableName::USER->value))
            ->addColumn(new Column\Integer(
                'user_id',
                options: ['autoincrement'=>true, 'length'=>10, 'unsigned'=>true]
            ))
            ->addColumn(new Column\Integer(
                'role_id',
                options: ['length'=>10, 'unsigned'=>true]
            ))
            ->addColumn(new Column\Varchar(
                'username',
                length: 32,
                nullable: false,
                options: []
            ))
            ->addColumn(new Column\Varchar(
                'email',
                length: 128,
                options: []
            ))
            ->addColumn(new Column\Varchar(
                'firstname',
                length: 32,
                nullable: true,
                options: []
            ))
            ->addColumn(new Column\Varchar(
                'lastname',
                length: 32,
                nullable: true,
                options: []
            ))
            ->addColumn(new Column\Varchar(
                'password_hash',
                length: 255,
                options: []
            ))
            ->addColumn(new MyColumn\Timestamp(
                'created',
                default: 'CURRENT_TIMESTAMP()',
                options: ['default_type' => ExpressionInterface::TYPE_LITERAL]
            ))
            ->addColumn(new MyColumn\Timestamp(
                'updated',
                default: 'CURRENT_TIMESTAMP()',
                options: ['on_update' => true, 'default_type' => ExpressionInterface::TYPE_LITERAL]
            ))
            ->addConstraint(new Constraint\PrimaryKey('user_id'))
            ->addConstraint(new Constraint\UniqueKey(
                'email',
                'FLYOK_USER__EMAIL'
            ))
            ->addConstraint(new Constraint\UniqueKey(
                'username',
                'FLYOK_USER__USERNAME'
            ))
            ->addConstraint(new Constraint\ForeignKey(
                'FLYOK_USER_ROLE_ID__FLYOK_ACL_ROLE_ID',
                'role_id',
                CoreTableName::ACL_ROLE->value,
                'role_id',
                'RESTRICT',
                'CASCADE',
            ))
        ;

        $context->getDbHelper()->runCreateTable($userTbl);
    }
}
