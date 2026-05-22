const express=require("express");
const { getAllUser, getUserBasedID, getUserBasedEmail, register, updateUser, deleteUser, deleteUserSoft,Login } = require("../controllers/userscontroller");
const authenticate = require("../middleware/authentication");
const authorization = require("../middleware/authorization");

const userRouter=express.Router();


userRouter.get("/",authenticate,authorization(["admin"])        ,getAllUser)
userRouter.get("/:id",getUserBasedID);
userRouter.get("/email",getUserBasedEmail);  
userRouter.post("/create",register);
userRouter.put("/update/:id",updateUser);
userRouter.delete("/delete/:id",deleteUser);
userRouter.delete("/softdelete/:id",deleteUserSoft);
userRouter.post("/login",Login);
module.exports=userRouter;