# Write a solution to find the employees who earn more than their managers.

select Employee.name as Employee
from Employee
         left join Employee as Manager on Employee.managerId = Manager.id
where Employee.salary > Manager.salary
