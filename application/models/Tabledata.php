<?php if (! defined('BASEPATH')) exit('No direct script access allowed');
// in this Model all database related method v.1.2
class TableData extends CI_Model{
	//simple select 
	public function selectRecords($fields,$tableName,$condition,$orderField='id',$orderType='desc'){
		return $this->db->select($fields)->where($condition)->order_by($orderField,$orderType)->get($tableName)->result();
	}

	public function selectRecordswhereIn($fields,$tableName,$condition,$columnname,$data,$orderField='id',$orderType='desc'){
		return $this->db->select($fields)->where($condition)->where_in($columnname,$data)->order_by($orderField,$orderType)->get($tableName)->result();
 	}


	public function selectRecordsIn($fields, $tableName, $condition, $where_in, $orderField = 'id', $orderType = 'desc') {
	    return $this->db->select($fields)
	        ->where($condition)
	        ->where_in(key($where_in), current($where_in))
	        ->order_by($orderField, $orderType)
	        ->get($tableName)
	        ->result();
	}
        // select record with limit
	public function selectRecordsLimit($fields, $tableName, $condition, $limit = 10, $orderField = 'id', $orderType = 'desc') {
    return $this->db->select($fields)
                    ->where($condition)
                    ->order_by($orderField, $orderType)
                    ->limit($limit, 1)
                    ->get($tableName)
                    ->result();
}

	//simple select
	public function selectORRecords($fields,$tableName,$condition,$orderField='id',$orderType='desc'){
	    return $this->db->select($fields)->or_where($condition)->order_by($orderField,$orderType)->get($tableName)->result();
	}
	
	//select record with pagnination
	public function selectPageRecords($fields,$tableName,$condition,$num,$offset,$orderField='id',$orderType='desc'){
		return $this->db->select($fields)->where($condition)->order_by($orderField,$orderType)->get($tableName,$num,$offset)->result();
	}
	//select with where_in
	public function selectCutomWhereInPage($fields, $tableName, $customCondition, $num, $offset) {
	    return $this->db->select($fields)
	        ->where_in('istandard_id', explode(',', $customCondition))
	        ->where('vstatus', 'enable')
	        ->get($tableName, $num, $offset)
	        ->result();
	}
	//select with group by 
	public function selectGroupPageRecord($fields,$tableName,$condition,$groupBy,$num,$offset){
		return $this->db->select($fields)->where($condition)->group_by($groupBy)->get($tableName,$num,$offset)->result();
	}
        public function selectRecordsGroupBy($fields, $tableName, $condition, $groupBy, $orderField = 'id', $orderType = 'desc') {
    return $this->db->select($fields)
                    ->where($condition)
                    ->group_by($groupBy)
                    ->order_by($orderField, $orderType)
                    ->get($tableName)
                    ->result();
}
	//where not 
	public function selectWhereNotIn($tableName, $field, $condition) {
	    return $this->db->where_not_in($field, $condition)->get($tableName)->result();
	}

	//count table records
	public function countTableRecords($tableName,$condition=array()){
		$query =$this->db->where($condition)->get($tableName);
		return $query->num_rows();
	}
	//count table recore with custom where
	public function countTableRecordsWhere($tableName,$condition){
		$query =$this->db->where("istandard_id in($condition) and vstatus='enable'",NULL,FALSE)->get($tableName);
		return $query->num_rows();
	}
	//insert data into database
	public function insertTableData($collection,$tableName){
		$this->db->insert_batch($tableName, $collection);
                
		return $this->db->insert_id();
	}
	//update table
	public function updateRecord($collection,$tableName,$condition){
            
		return $this->db->update($tableName, $collection,$condition);
	}
	//Fix Delete:
	public function fixDelete($tableName,$condition){
		 return $this->db->delete($tableName,$condition);
	}
	//delete or update database
	public function deleteRecord($collection,$tableName,$condition){
		return $this->db->update($tableName, $collection,$condition);
	}
	// delete record
	public function MultipleDeleterecord($tableName,$attribute,$inarray,$collection){
		$this->db->where_in($attribute,$inarray);
		$this->db->update($tableName,$collection); 
	} 
        public function doublejoin($table1, $table2,$condition1, $wherecondition=array() ) {

              $this->db->select ( '*' ); 
              $this->db->from ( $table1 );
              $this->db->join ( $table2, $condition1 );
              $this->db->where($wherecondition);
//              $this->db->order_by('add_data.id', $orderType);
              $query = $this->db->get ();
              return $query->result ();
          }
	//delete multiple records
	public function deleteCheckedRecord($collection, $tableName, $condition) {
	    $field = array_keys($collection)[0];
	    $value = $collection[$field];
	    $this->db->where_in('b_id', explode(',', $condition));
	    return $this->db->update($tableName, [$field => $value]);
	}
	
	public function deleteCheckedRecordByattribute($collection,$tableName,$condition,$tbfield){
		$field = array_keys($collection);
		$values = array_values($collection);
		$query = "UPDATE $tableName SET $field[0] ='$values[0]' where $tbfield in ($condition)";
		return $this->db->query($query);
	}
	//simple join
	public function singleJoin($masterTable,$parentTable,$select,$condition, $wherecondition,$stringwhere=''){
		$this->db->select($select);
		$this->db->from($masterTable);
		$this->db->join($parentTable,$condition);
        $this->db->where($wherecondition);
         if($stringwhere !=''){
        	$this->db->where($stringwhere);
        }
		return $this->db->get()->result();

	}
        public function singleJoinLeft($masterTable,$parentTable,$select,$condition, $wherecondition){
		$this->db->select($select);
		$this->db->from($masterTable);
		$this->db->join($parentTable,$condition, 'left');
                $this->db->where($wherecondition);
                $this->db->order_by('add_data.dts', 'desc');
		return $this->db->get()->result();
	}

			public function singleJoinOrderby($masterTable,$parentTable,$select,$condition, $wherecondition,$orderBy=NULL, $orderType=NULL,$groupBy=NULL){
				$this->db->select($select);
				$this->db->from($masterTable);
				$this->db->join($parentTable,$condition, 'left');
				      $this->db->where($wherecondition);
				       $this->db->group_by($groupBy);
				      $this->db->order_by($orderBy, $orderType);
				return $this->db->get()->result();
			}

			public function doubleJoinOrderby($masterTable,$parentTable,$parentTable2,$select,$condition,$condition2, $wherecondition,$orderBy=NULL, $orderType=NULL,$groupBy=NULL){
				$this->db->select($select);
				$this->db->from($masterTable);
				$this->db->join($parentTable,$condition, 'left');
				$this->db->join($parentTable2,$condition2, 'left');
				      $this->db->where($wherecondition);
				       $this->db->group_by($groupBy);
				      $this->db->order_by($orderBy, $orderType);
				return $this->db->get()->result();
			}


         public function singlejoinwithgroupby($masterTable,$parentTable,$select,$condition, $wherecondition, $groupBy, $orderField=NULL, $orderType=NULL){
		$this->db->select($select);
		$this->db->from($masterTable);
		$this->db->join($parentTable,$condition);
                $this->db->where($wherecondition);
                $this->db->group_by($groupBy);
                if($orderField !=NULL){
                    $this->db->order_by($orderField,$orderType);
                }
		return $this->db->get()->result();
	}
        public function singleJoinWithPagination($masterTable,$parentTable,$select,$condition,$offset,$wherecondition,$num,$groupBy, $ordersby){
            $this->db->select($select);
            $this->db->from($masterTable);
            $this->db->join($parentTable, $condition);
            $this->db->order_by(''.$ordersby.'');
             $this->db->group_by($groupBy);
            $this->db->where($wherecondition);
            $this->db->limit($num, $offset);
            $query = $this->db->get();
           
            return $query->result();
   
        }

         public function countsingleJoinWithPagination($masterTable, $parentTable, $select, $condition, $wherecondition = array(), $groupBy = '', $ordersby = '') {
			    $this->db->select($select);
			    $this->db->from($masterTable);
			    $this->db->join($parentTable, $condition);

			    if (!empty($ordersby)) {
			        $this->db->order_by($ordersby);
			    }

			    if (!empty($groupBy)) {
			        $this->db->group_by($groupBy);
			    }

			    if (!empty($wherecondition)) {
			        $this->db->where($wherecondition);
			    }

			    $query = $this->db->get();
			    return $query->num_rows();
			}

        
        public function qa_list($table1, $table2, $table3,$condition1, $condition2, $wherecondition=array(), $orderType='desc', $select="*") {

              $this->db->select ($select); 
              $this->db->from ( $table1 );
              $this->db->join ( $table2, $condition1 , 'left' );
              $this->db->join ( $table3, $condition2 , 'left' );
              $this->db->where($wherecondition);
//              $this->db->order_by('add_data.id', $orderType);
              $query = $this->db->get ();
              return $query->result ();
          }
           
          public function tripaljoin($table1, $table2, $table3,$condition1, $condition2, $wherecondition=array(),$stringwher="" , $select="*") {
 
              $this->db->select ($select ); 
              $this->db->from ( $table1 );
              $this->db->join ( $table2, $condition1 );
              $this->db->join ( $table3, $condition2 );
              $this->db->where($wherecondition);
              if($stringwher!=''){
              	 $this->db->where($stringwher);
              }
//              $this->db->order_by('add_data.id', $orderType);
              $query = $this->db->get();
              return $query->result();
          }
          public function tripalLeftJoin($table1, $table2, $table3,$condition1, $condition2, $wherecondition=array() ) {

              $this->db->select ( '*' ); 
              $this->db->from ( $table1 );
              $this->db->join ( $table2, $condition1 , 'left');
              $this->db->join ( $table3, $condition2 , 'left');
              $this->db->where($wherecondition);
//              $this->db->order_by('add_data.id', $orderType);
              $query = $this->db->get ();
              return $query->result ();
          }
          
          
          
	
	//check duplicate
	public function checkDuplicate($tableName,$condition){
		$query = $this->db->get_where($tableName,$condition);	
		if($query->num_rows()>=1){
			return true;
		}else{
			return false;
		}
	}
	//get single record value
	public function getSingleRecord($tableName,$condition,$returnField){
		$res = $this->db->select($returnField)->where($condition)->get($tableName)->result();
		return $res[0]->$returnField;
	}
	//sum of indivisual column
	public function sumVamlue($tableName,$condition,$sumbField){
		return $this->db->select_sum($sumbField)->where($condition)->get($tableName)->result();
	}
	//sum with group by
	public function submValueWithGroup($tableName,$condition,$sumbField,$groupBy){
		return $this->db->select_sum($sumbField)->where($condition)->group_by($groupBy)->get($tableName)->result();
	}
	//Get max order number Function:
	public function getMaxOrderNo($fields,$condition,$tableName){
		$res= $this->db->select_max($fields)->where($condition)->get($tableName)->result();
		return $res[0]->$fields;
	}
	//Get Data in liver serach
	public function getLivesearch($tableName, $excond = array(), $like = array(), $select = '*') {
	    $this->db->select($select);
	    $this->db->from($tableName);
	    $this->db->where($excond);
	    if (!empty($like)) {
	        foreach ($like as $k => $v) {
	            $this->db->like($k, $v);
	        }
	    }
	    $this->db->limit(15);
	    return $this->db->get()->result();
	}
	 //truncate table
	 public function truncateTable($tableName){
		 $this->db->truncate($tableName); 
	 }
}
?>