<?php

require_once(ROOT . '/core/Model.php');

class PackageModel extends Model {
    private const ROUTE_TITLES = [
        201 => 'Hà Nội - Thanh Hóa',
        202 => 'Hà Nội - Thành phố Hồ Chí Minh',
        203 => 'Hà Nội - Nghệ An',
        204 => 'Hà Nội - Bắc Ninh',
        205 => 'Hà Nội - Nam Định'
    ];

    public function getRouteTitles() {
        return self::ROUTE_TITLES;
    }

    public function getFeaturedPackages($limit = 4) {
        $limit = (int)$limit;
        $sql = "SELECT * FROM tbltourpackages ORDER BY rand() LIMIT " . $limit;
        $query = $this->db->prepare($sql);
        $query->execute();
        return $query->fetchAll(PDO::FETCH_OBJ);
    }

    public function getFeaturedPackagesPaginated($limit, $offset) {
        $limit = (int)$limit;
        $offset = (int)$offset;
        $sql = "SELECT * FROM tbltourpackages ORDER BY Creationdate DESC LIMIT :limit OFFSET :offset";
        $query = $this->db->prepare($sql);
        $query->bindParam(':limit', $limit, PDO::PARAM_INT);
        $query->bindParam(':offset', $offset, PDO::PARAM_INT);
        $query->execute();
        return $query->fetchAll(PDO::FETCH_OBJ);
    }

    public function getTotalToursCount() {
        $sql = "SELECT COUNT(*) as total FROM tbltourpackages";
        $query = $this->db->prepare($sql);
        $query->execute();
        $result = $query->fetch(PDO::FETCH_OBJ);
        return $result->total;
    }

    public function getDistinctLocations() {
        $sql = "SELECT DISTINCT PackageLocation FROM tbltourpackages WHERE PackageLocation <> '' ORDER BY PackageLocation";
        $query = $this->db->prepare($sql);
        $query->execute();
        return $query->fetchAll(PDO::FETCH_OBJ);
    }

    public function getDistinctTypes() {
        $sql = "SELECT DISTINCT PackageType FROM tbltourpackages WHERE PackageType <> '' ORDER BY PackageType";
        $query = $this->db->prepare($sql);
        $query->execute();
        return $query->fetchAll(PDO::FETCH_OBJ);
    }

    public function getFilteredPackages($keyword, $type, $price) {
        $sql = "SELECT * FROM tbltourpackages WHERE 1=1";
        if($keyword !== '') {
            $routeCase = 'CASE PackageId';
            foreach (self::ROUTE_TITLES as $packageId => $routeTitle) {
                $routeCase .= ' WHEN ' . (int)$packageId . ' THEN ' . $this->db->quote($routeTitle);
            }
            $routeCase .= " ELSE '' END";
            $sql .= " AND ($routeCase LIKE :route_keyword)";
        }
        if($type !== '') {
            $sql .= " AND PackageType = :type";
        }
        if($price === 'up-to-200') {
            $sql .= " AND PackagePrice <= 200000";
        } elseif($price === '200-300') {
            $sql .= " AND PackagePrice > 200000 AND PackagePrice <= 300000";
        } elseif($price === 'over-300') {
            $sql .= " AND PackagePrice > 300000";
        }
        $sql .= " ORDER BY Creationdate DESC";

        $query = $this->db->prepare($sql);
        if($keyword !== '') {
            $likeKeyword = "%".$keyword."%";
            $query->bindParam(':route_keyword', $likeKeyword, PDO::PARAM_STR);
        }
        if($type !== '') {
            $query->bindParam(':type', $type, PDO::PARAM_STR);
        }
        $query->execute();
        return $query->fetchAll(PDO::FETCH_OBJ);
    }

    public function getPackageById($id) {
        $sql = "SELECT * from tbltourpackages where PackageId=:id";
        $query = $this->db->prepare($sql);
        $query->bindParam(':id', $id, PDO::PARAM_INT);
        $query->execute();
        return $query->fetch(PDO::FETCH_OBJ);
    }
}
