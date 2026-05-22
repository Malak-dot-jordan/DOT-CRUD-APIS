const bcrypt = require('bcrypt');

const jwt = require("jsonwebtoken");

 const hashing=async(password)=>{
    return  await bcrypt.hash(password, 10);
}
 
const generateToken=()=>{
    const payload={
        id:"12345",
        role:"admin"
    }
    return jwt.sign(payload,SECRET,{expiresIn:"1hr"});
}

    const SECRET="secret";

const run =async()=>{
    const hashedPassword = await hashing("admin123");
// console.log(hashedPassword);
console.log(generateToken());
console.log("--------------------");
const decoded=jwt.verify(generateToken(),SECRET);
console.log("decoded:", decoded);

}
run();
module.exports=hashing;