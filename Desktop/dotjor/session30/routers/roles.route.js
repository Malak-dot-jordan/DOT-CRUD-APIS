const express = require('express');
const { createRole, fetchRoles } = require('../controllers/roles.controller');

const roleRouter = express.Router();


roleRouter.post("/create",createRole);

roleRouter.get("/fetch",fetchRoles);


module.exports=roleRouter;