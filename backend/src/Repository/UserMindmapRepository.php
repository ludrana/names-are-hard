<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\MindmapShare;
use App\Entity\User;
use App\Entity\UserMindmap;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<UserMindmap>
 */
class UserMindmapRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, UserMindmap::class);
    }

    public function findAllFiltered(User $user, bool $sharedOnly, bool $authoredOnly): array
    {
        $sql = <<<SQL
            WITH data AS (
                SELECT um.*,
                   1 AS is_authored,
                   CASE WHEN EXISTS(
                       SELECT FROM mindmap_share 
                              WHERE mindmap_id = um.id
                              AND status = :status
                   ) THEN 1 ELSE 0 END AS is_shared
                FROM user_mindmap um
                WHERE um.creator_id = :user
                UNION ALL 
                SELECT um2.*,
                   0 AS is_authored,
                   1 AS is_shared
                FROM user_mindmap um2
                INNER JOIN mindmap_share us ON um2.id = us.mindmap_id
                WHERE us.usr_id = :user
                AND us.status = :status
            )
            SELECT data.id,
                   data.name,
                   data.created_at,
                   data.is_authored,
                   data.is_shared,
                   history.last_edit,
                   u.username
            FROM data
            INNER JOIN "user" u ON u.id = data.creator_id
            LEFT JOIN LATERAL (
                SELECT entry_date AS last_edit
                FROM mindmap_history
                WHERE mindmap_id = data.id
                ORDER BY entry_date DESC
                LIMIT 1
            ) history ON TRUE
        SQL;

        if ($authoredOnly) {
            $sql .= ' AND is_authored = 1';
        }
        if ($sharedOnly) {
            $sql .= ' AND is_shared = 1';
        }
        $sql .= ' ORDER BY COALESCE(last_edit, created_at) DESC';

        $stmt = $this->getEntityManager()->getConnection()->prepare($sql);
        $stmt->bindValue('user', $user->getId());
        $stmt->bindValue('status', MindmapShare::STATUS_OK);

        return $stmt->executeQuery()->fetchAllAssociative();
    }

    //    /**
    //     * @return UserMindmap[] Returns an array of UserMindmap objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('u')
    //            ->andWhere('u.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('u.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?UserMindmap
    //    {
    //        return $this->createQueryBuilder('u')
    //            ->andWhere('u.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
